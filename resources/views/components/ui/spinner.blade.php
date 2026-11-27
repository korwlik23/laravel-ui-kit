@props([
    'size' => 'default',
    'label' => null,
])

@php
    $sizes = [
        'sm' => 'size-3',
        'default' => 'size-4',
        'lg' => 'size-6',
    ];
@endphp

<svg role="status" aria-label="{{ $label ?? __('ui-kit::ui.ui_loading') }}" data-slot="spinner" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->merge(['class' => 'shrink-0 motion-safe:animate-spin ' . ($sizes[$size] ?? $sizes['default'])]) }}>
    <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
</svg>
