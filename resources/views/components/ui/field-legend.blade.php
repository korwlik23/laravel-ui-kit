@props(['variant' => 'legend'])

<legend data-slot="field-legend"
        data-variant="{{ $variant === 'label' ? 'label' : 'legend' }}"
        {{ $attributes->merge(['class' => 'mb-3 font-medium ' . ($variant === 'label' ? 'text-sm' : 'text-base')]) }}>
    {{ $slot }}
</legend>
