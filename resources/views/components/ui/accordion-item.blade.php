@props(['value'])

<div data-slot="accordion-item" x-data="{ itemValue: @js((string) $value) }" {{ $attributes->merge(['class' => 'border-b last:border-b-0']) }}>
    {{ $slot }}
</div>
