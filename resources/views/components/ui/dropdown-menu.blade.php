{{-- shadcn DropdownMenu. Slots: `trigger` (button label), default = dropdown-menu-item / -label / -separator. --}}
@props([
    'align' => 'start',
    'side' => 'bottom',
    'width' => 'auto',
    'variant' => 'outline',
    'label' => null,
])

@php
    $widths = ['auto' => 'min-w-[8rem]', 'sm' => 'w-40', 'md' => 'w-56', 'lg' => 'w-64', 'xl' => 'w-80'];
    $aligns = ['start' => 'left-0', 'center' => 'left-1/2 -translate-x-1/2', 'end' => 'right-0'];
    $sides = ['bottom' => 'top-full mt-1 origin-top', 'top' => 'bottom-full mb-1 origin-bottom'];
    $triggers = [
        'outline' => 'h-9 px-4 border bg-background shadow-xs hover:bg-accent hover:text-accent-foreground dark:border-input dark:bg-input/30 dark:hover:bg-input/50',
        'ghost' => 'h-9 px-4 hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent/50',
        'icon' => 'size-9 hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent/50',
    ];
@endphp

<div data-slot="dropdown-menu"
     x-data="{
         open: false,
         items() { return Array.from(this.$refs.content.querySelectorAll('[role=menuitem]:not([aria-disabled=true])')); },
         show(focus = 'first') {
             this.open = true;
             // x-show reveals the menu on a later frame; retry until the target item can actually take focus.
             const focusItem = (tries) => {
                 const list = this.items(); const el = focus === 'last' ? list[list.length - 1] : list[0];
                 if (!el) return;
                 el.focus();
                 if (document.activeElement !== el && tries > 0) requestAnimationFrame(() => focusItem(tries - 1));
             };
             this.$nextTick(() => focusItem(10));
         },
         hide(returnFocus = true) { if (!this.open) return; this.open = false; if (returnFocus) this.$refs.trigger.focus(); },
         step(delta) {
             const list = this.items(); if (!list.length) return;
             const index = list.indexOf(document.activeElement);
             list[(index + delta + list.length) % list.length].focus();
         },
         onMenuKey(event) {
             const keys = { ArrowDown: () => this.step(1), ArrowUp: () => this.step(-1), Home: () => this.items()[0]?.focus(), End: () => this.items().at(-1)?.focus() };
             if (keys[event.key]) { event.preventDefault(); keys[event.key](); }
             else if (event.key === 'Tab') { this.hide(false); }
         },
     }"
     x-on:keydown.escape="if (open) { $event.preventDefault(); $event.stopPropagation(); hide(); }"
     x-on:click.outside="hide(false)"
     {{ $attributes->merge(['class' => 'relative inline-block']) }}>
    <button type="button" x-ref="trigger" data-slot="dropdown-menu-trigger"
            x-on:click="open ? hide(false) : show()"
            x-on:keydown.arrow-down.prevent="show('first')"
            x-on:keydown.arrow-up.prevent="show('last')"
            x-bind:aria-expanded="open ? 'true' : 'false'"
            aria-haspopup="menu"
            @if($label) aria-label="{{ $label }}" @endif
            class="inline-flex items-center justify-center gap-2 rounded-md text-sm font-medium whitespace-nowrap transition-all outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-4 [&_svg]:shrink-0 {{ $triggers[$variant] ?? $triggers['outline'] }}">
        {{ $trigger }}
    </button>
    <div x-ref="content" data-slot="dropdown-menu-content" role="menu"
         x-show="open"
         x-transition:enter="transition duration-100 ease-out motion-reduce:transition-none"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition duration-75 ease-in motion-reduce:transition-none"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-on:keydown="onMenuKey($event)"
         x-on:click="if ($event.target.closest('[role=menuitem]:not([aria-disabled=true])')) hide()"
         style="display: none"
         class="absolute z-50 {{ $sides[$side] ?? $sides['bottom'] }} {{ $aligns[$align] ?? $aligns['start'] }} {{ $widths[$width] ?? $widths['auto'] }} overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md">
        {{ $slot }}
    </div>
</div>
