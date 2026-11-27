@props(['variant' => 'default'])

@php
    $variants = [
        'default' => 'gap-2 [&_svg]:size-4',
        'icon' => 'size-8 rounded-sm border bg-muted [&_svg]:size-4',
        'image' => 'size-10 overflow-hidden rounded-sm',
    ];
@endphp

<div data-slot="item-media" data-variant="{{ $variant }}" {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center ' . ($variants[$variant] ?? $variants['default'])]) }}>{{ $slot }}</div>
