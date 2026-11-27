@once
<script>
    window.uiMenubar = function () {
        return {
            current: null,
            triggers() { return Array.from(this.$root.querySelectorAll('[data-menubar-trigger]')); },
            trigger(name) { return this.triggers().find((el) => el.dataset.menu === name); },
            items(name) { return Array.from(this.$root.querySelectorAll(`[data-menubar-content="${name}"] [role="menuitem"]:not([disabled])`)); },
            focusFirst(name) { this.$nextTick(() => this.items(name)[0]?.focus()); },
            close() {
                const name = this.current;
                const inside = document.activeElement?.closest?.('[data-menubar-content]');
                this.current = null;
                if (inside && name) this.trigger(name)?.focus();
            },
            keydown(event) {
                const triggers = this.triggers();
                const focused = triggers.indexOf(document.activeElement);
                const active = this.current ? triggers.findIndex((el) => el.dataset.menu === this.current) : focused;
                if (event.key === 'Escape' && this.current) {
                    event.preventDefault();
                    const name = this.current;
                    this.current = null;
                    this.trigger(name)?.focus();
                } else if (active >= 0 && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
                    event.preventDefault();
                    const step = event.key === 'ArrowRight' ? 1 : -1;
                    const next = triggers[(active + step + triggers.length) % triggers.length];
                    if (this.current) {
                        this.current = next.dataset.menu;
                        this.focusFirst(next.dataset.menu);
                    } else {
                        next.focus();
                    }
                } else if (focused >= 0 && event.key === 'ArrowDown') {
                    event.preventDefault();
                    this.current = triggers[focused].dataset.menu;
                    this.focusFirst(this.current);
                } else if (this.current && (event.key === 'ArrowDown' || event.key === 'ArrowUp')) {
                    const items = this.items(this.current);
                    const index = items.indexOf(document.activeElement);
                    event.preventDefault();
                    items[(index + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length]?.focus();
                }
            },
        };
    };
</script>
@endonce

<div data-slot="menubar" role="menubar" aria-label="{{ __('ui-kit::ui.ui_menubar') }}" x-data="uiMenubar()" x-on:keydown="keydown($event)" x-on:click.outside="close()"
     {{ $attributes->merge(['class' => 'flex h-9 items-center gap-1 rounded-md border bg-background p-1 shadow-xs']) }}>
    {{ $slot }}
</div>
