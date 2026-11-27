@props([
    'orientation' => 'horizontal',
    'decorative' => false,
])

@php
    $vertical = $orientation === 'vertical';
@endphp

<div data-slot="separator" role="{{ $decorative ? 'none' : 'separator' }}" aria-orientation="{{ $orientation }}" {{ $attributes->merge(['class' => 'shrink-0 bg-border ' . ($vertical ? 'h-full w-px' : 'h-px w-full')]) }}></div>
