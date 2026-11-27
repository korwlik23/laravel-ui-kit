@props([
    'orientation' => 'vertical',
    'label' => null,
])

@php
    $overflow = [
        'vertical' => 'overflow-y-auto overflow-x-hidden',
        'horizontal' => 'overflow-x-auto overflow-y-hidden',
        'both' => 'overflow-auto',
    ];
@endphp

<div role="region" tabindex="0" aria-label="{{ $label ?? __('ui-kit::ui.ui_scroll_area') }}" data-slot="scroll-area" {{ $attributes->merge(['class' => 'relative rounded-md border p-4 ' . ($overflow[$orientation] ?? $overflow['vertical']) . ' [scrollbar-width:thin] [scrollbar-color:var(--border)_transparent] focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50']) }}>{{ $slot }}</div>
