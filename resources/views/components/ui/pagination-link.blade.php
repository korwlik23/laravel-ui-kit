@props([
    'href' => null,
    'active' => false,
])

@php
    $classes = 'inline-flex h-9 min-w-9 items-center justify-center gap-2 whitespace-nowrap rounded-md border px-3 text-sm font-medium outline-none transition-colors focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 motion-reduce:transition-none';
    $state = $active
        ? 'border-input bg-background text-foreground shadow-xs'
        : 'border-transparent text-foreground hover:bg-accent hover:text-accent-foreground';
@endphp

@if($href)
    <a
        href="{{ $href }}"
        data-slot="pagination-link"
        @if($active) aria-current="page" @endif
        {{ $attributes->merge(['class' => $classes.' '.$state]) }}
    >{{ $slot }}</a>
@else
    <span
        data-slot="pagination-link"
        aria-disabled="true"
        @if($active) aria-current="page" @endif
        {{ $attributes->merge(['class' => $classes.' '.$state.' pointer-events-none opacity-50']) }}
    >{{ $slot }}</span>
@endif
