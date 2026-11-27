@props([
    'type' => 'single',
    'collapsible' => false,
    'value' => null,
    'id' => null,
])

@php
    $uid = $id ?: uniqid('accordion-');
    $multiple = $type === 'multiple';
    $initial = $value === null ? [] : array_values(array_map('strval', (array) $value));
@endphp

<div
    data-slot="accordion"
    x-data='{
        uid: {{ json_encode($uid) }},
        multiple: {{ json_encode($multiple) }},
        collapsible: {{ json_encode((bool) $collapsible) }},
        values: {{ json_encode($initial) }},
        isOpen(v) { return this.values.includes(v); },
        toggle(v) {
            if (this.isOpen(v)) {
                if (!this.multiple && !this.collapsible) return;
                this.values = this.values.filter((x) => x !== v);
            } else {
                this.values = this.multiple ? [...this.values, v] : [v];
            }
        },
        focusTrigger(event) {
            const root = event.currentTarget.closest("[data-slot=accordion]");
            const triggers = Array.from(root.querySelectorAll("[data-slot=accordion-trigger]"));
            const index = triggers.indexOf(event.currentTarget);
            const last = triggers.length - 1;
            const targets = { ArrowDown: index >= last ? 0 : index + 1, ArrowUp: index <= 0 ? last : index - 1, Home: 0, End: last };
            if (!(event.key in targets)) return;
            event.preventDefault();
            triggers[targets[event.key]].focus();
        }
    }'
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    {{ $slot }}
</div>
