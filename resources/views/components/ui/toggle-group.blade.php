@props([
    'type' => 'single',
    'name' => null,
    'value' => null,
    'label' => null,
    'variant' => 'default',
    'size' => 'default',
])

@php
    $multiple = $type === 'multiple';
    $initial = array_values(array_map('strval', array_filter((array) $value, fn ($v) => $v !== null && $v !== '')));
    if (! $multiple) {
        $initial = array_slice($initial, 0, 1);
    }
    $fieldName = $name ? ($multiple && ! str_ends_with($name, '[]') ? $name . '[]' : $name) : null;
    $outline = $variant === 'outline';

    // Item styling is driven from the group so items stay simple and share one size/variant.
    $itemPrefix = '[&>[data-slot=toggle-group-item]]:';
    $itemSize = ['sm' => 'h-8 min-w-8 px-1.5 text-xs', 'lg' => 'h-10 min-w-10 px-2.5'][$size] ?? '';
    $itemVariant = $outline ? 'border border-input bg-transparent shadow-xs hover:bg-accent hover:text-accent-foreground' : '';
    $itemClasses = collect(explode(' ', trim($itemSize . ' ' . $itemVariant)))
        ->filter()
        ->map(fn ($c) => $itemPrefix . $c)
        ->implode(' ');
    $joined = $outline
        ? '[&>[data-slot=toggle-group-item]:not(:first-child)]:border-l-0 [&>[data-slot=toggle-group-item]:not(:first-child)]:rounded-l-none [&>[data-slot=toggle-group-item]:not(:last-child)]:rounded-r-none'
        : '';
    $class = trim('inline-flex w-fit items-center ' . ($outline ? 'gap-0' : 'gap-1') . ' ' . $itemClasses . ' ' . $joined);
@endphp

<div role="group"
     data-slot="toggle-group"
     data-type="{{ $multiple ? 'multiple' : 'single' }}"
     data-variant="{{ $outline ? 'outline' : 'default' }}"
     data-size="{{ $size }}"
     @if($label) aria-label="{{ $label }}" @endif
     x-data="{
         multiple: {{ $multiple ? 'true' : 'false' }},
         selected: @js($initial),
         fieldName: @js($fieldName),
         isPressed(v) { return this.selected.includes(v); },
         toggle(v) {
             if (this.isPressed(v)) {
                 this.selected = this.multiple ? this.selected.filter((x) => x !== v) : [];
             } else {
                 this.selected = this.multiple ? [...this.selected, v] : [v];
             }
         },
         items() { return Array.from($el.querySelectorAll('[data-slot=toggle-group-item]:not(:disabled)')); },
         focusItem(items, target) {
             items.forEach((el) => { el.tabIndex = el === target ? 0 : -1; });
             target.focus();
         },
         sync() {
             const items = this.items();
             const start = items.find((el) => this.isPressed(el.dataset.value)) || items[0];
             items.forEach((el) => { el.tabIndex = el === start ? 0 : -1; });
         },
         move(e, step) {
             const items = this.items();
             if (! items.length) return;
             e.preventDefault();
             const i = items.indexOf(e.target);
             this.focusItem(items, i < 0 ? items[0] : items[(i + step + items.length) % items.length]);
         },
         edge(e, last) {
             const items = this.items();
             if (! items.length) return;
             e.preventDefault();
             this.focusItem(items, last ? items[items.length - 1] : items[0]);
         }
     }"
     x-init="sync()"
     x-on:keydown.arrow-right="move($event, 1)"
     x-on:keydown.arrow-down="move($event, 1)"
     x-on:keydown.arrow-left="move($event, -1)"
     x-on:keydown.arrow-up="move($event, -1)"
     x-on:keydown.home="edge($event, false)"
     x-on:keydown.end="edge($event, true)"
     {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
    @if($fieldName)
        <template x-for="v in selected" :key="v">
            <input type="hidden" :name="fieldName" :value="v">
        </template>
    @endif
</div>
