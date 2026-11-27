@props([
    'variant' => 'default',
    'size' => 'default',
])

@php
    $variants = [
        'default' => 'border-transparent',
        'outline' => 'border-border',
        'muted' => 'border-transparent bg-muted/50',
    ];
    $sizes = [
        'default' => 'p-4 gap-4',
        'sm' => 'px-4 py-3 gap-2.5',
        'xs' => 'px-3 py-2.5 gap-2.5',
    ];
@endphp

<div data-slot="item" data-variant="{{ $variant }}" data-size="{{ $size }}" {{ $attributes->merge(['class' => 'flex flex-wrap items-center rounded-md border text-sm transition-colors ' . ($variants[$variant] ?? $variants['default']) . ' ' . ($sizes[$size] ?? $sizes['default'])]) }}>{{ $slot }}</div>
