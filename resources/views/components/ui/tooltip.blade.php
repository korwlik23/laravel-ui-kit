@props([
    'content' => null,
    'position' => 'top',
    'id' => null,
])

@php
    $tooltipId = $id ?: uniqid('tooltip-');
    $positions = [
        'top' => 'bottom-full left-1/2 mb-2 -translate-x-1/2',
        'right' => 'left-full top-1/2 ml-2 -translate-y-1/2',
        'bottom' => 'left-1/2 top-full mt-2 -translate-x-1/2',
        'left' => 'right-full top-1/2 mr-2 -translate-y-1/2',
    ];
    $arrows = [
        'top' => 'top-full left-1/2 -translate-x-1/2 -translate-y-1/2',
        'right' => 'right-full top-1/2 -translate-y-1/2 translate-x-1/2',
        'bottom' => 'bottom-full left-1/2 -translate-x-1/2 translate-y-1/2',
        'left' => 'left-full top-1/2 -translate-y-1/2 -translate-x-1/2',
    ];
    $resolvedPosition = isset($positions[$position]) ? $position : 'top';
@endphp

<span data-slot="tooltip" x-data="{ visible: false }" x-on:mouseenter="visible = true" x-on:mouseleave="visible = false" x-on:focusin="visible = true" x-on:focusout="visible = false" aria-describedby="{{ $tooltipId }}" tabindex="0" {{ $attributes->merge(['class' => 'relative inline-flex']) }}>
    {{ $slot }}
    <span id="{{ $tooltipId }}" x-show="visible" x-transition style="display: none" role="tooltip" class="pointer-events-none absolute z-50 w-fit whitespace-nowrap rounded-md bg-primary px-3 py-1.5 text-xs text-balance text-primary-foreground motion-reduce:transition-none {{ $positions[$resolvedPosition] }}">
        {{ $content }}
        <span aria-hidden="true" class="absolute size-2.5 rotate-45 rounded-[2px] bg-primary {{ $arrows[$resolvedPosition] }}"></span>
    </span>
</span>
