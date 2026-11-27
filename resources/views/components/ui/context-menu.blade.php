@once
<script>
    window.uiContextMenu = function () {
        return {
            open: false,
            x: 0,
            y: 0,
            show(x, y) {
                this.x = x;
                this.y = y;
                this.open = true;
                this.$nextTick(() => {
                    const menu = this.$refs.menu;
                    this.x = Math.max(0, Math.min(this.x, window.innerWidth - menu.offsetWidth - 8));
                    this.y = Math.max(0, Math.min(this.y, window.innerHeight - menu.offsetHeight - 8));
                    this.items()[0]?.focus();
                });
            },
            openAt(event) { this.show(event.clientX, event.clientY); },
            openFromKey() {
                const rect = this.$refs.region.getBoundingClientRect();
                this.show(rect.left + 8, rect.top + 8);
            },
            items() { return Array.from(this.$refs.menu.querySelectorAll('[role="menuitem"]:not([disabled])')); },
            close(restore = false) {
                if (!this.open) return;
                this.open = false;
                if (restore) this.$refs.region.focus();
            },
            keydown(event) {
                const items = this.items();
                const index = items.indexOf(document.activeElement);
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    const step = event.key === 'ArrowDown' ? 1 : -1;
                    items[(index + step + items.length) % items.length]?.focus();
                } else if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    (event.key === 'Home' ? items[0] : items[items.length - 1])?.focus();
                }
            },
        };
    };
</script>
@endonce

<div data-slot="context-menu" x-data="uiContextMenu()" x-on:keydown.escape.window="close(true)" {{ $attributes->merge(['class' => 'relative']) }}>
    <div x-ref="region" tabindex="0" aria-haspopup="menu"
         x-on:contextmenu.prevent="openAt($event)"
         x-on:keydown="if ($event.key === 'F10' && $event.shiftKey) { $event.preventDefault(); openFromKey() }"
         class="flex min-h-40 w-full items-center justify-center rounded-md border border-dashed p-6 text-center text-sm text-muted-foreground outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
        {{ $trigger }}
    </div>

    <div x-ref="menu" x-show="open" x-cloak style="display: none" x-transition.opacity.duration.100ms
         x-on:keydown="keydown($event)" x-on:click.outside="close()"
         role="menu" aria-label="{{ __('ui-kit::ui.ui_page_actions') }}"
         x-bind:style="{ left: x + 'px', top: y + 'px' }"
         class="fixed z-50 min-w-[8rem] overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md">
        {{ $slot }}
    </div>
</div>
