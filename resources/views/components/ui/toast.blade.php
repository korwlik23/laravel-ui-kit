@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => true,
    'open' => true,
])

@php
    $variant = $variant === 'destructive' ? 'danger' : $variant;
    $variants = [
        'success' => ['class' => 'border-success/40', 'role' => 'status', 'live' => 'polite'],
        'warning' => ['class' => 'border-warning/40', 'role' => 'alert', 'live' => 'assertive'],
        'danger' => ['class' => 'border-destructive/40', 'role' => 'alert', 'live' => 'assertive'],
        'info' => ['class' => 'border-info/40', 'role' => 'status', 'live' => 'polite'],
    ];
    $current = $variants[$variant] ?? $variants['info'];
@endphp

<div data-slot="toast" x-data="{ show: @js((bool) $open) }" x-show="show" x-transition role="{{ $current['role'] }}" aria-live="{{ $current['live'] }}" aria-atomic="true" {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-md border bg-popover px-4 py-3 text-sm text-popover-foreground shadow-lg ' . $current['class']]) }}>
    <div class="min-w-0 flex-1">
        @if($title)<p class="font-semibold">{{ $title }}</p>@endif
        <div>{{ $slot }}</div>
    </div>
    @if($dismissible)
        <button type="button" x-on:click="show = false" class="shrink-0 rounded-xs p-1 opacity-70 transition-opacity hover:opacity-100 outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50" aria-label="{{ __('ui-kit::ui.ui_dismiss') }}">
            <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    @endif
</div>
