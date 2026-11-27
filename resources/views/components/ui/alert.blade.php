@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
    'icon' => true,
])

@php
    $variant = $variant === 'destructive' ? 'danger' : $variant;
    $variants = [
        'success' => ['class' => 'border-success/30 bg-success/10 text-success', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        'danger' => ['class' => 'border-destructive/30 bg-card text-destructive', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        'warning' => ['class' => 'border-warning/30 bg-warning/10 text-warning', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z'],
        'info' => ['class' => 'border-info/30 bg-info/10 text-info', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    $current = $variants[$variant] ?? $variants['info'];
    $role = in_array($variant, ['danger', 'warning'], true) ? 'alert' : 'status';
@endphp

<div data-slot="alert" role="{{ $role }}" aria-live="polite"
     @if($dismissible) x-data="{ show: true }" x-show="show" x-transition @endif
     {{ $attributes->merge(['class' => 'relative w-full rounded-lg border px-4 py-3 text-sm ' . $current['class']]) }}>
    <div class="flex items-start gap-3">
        @if($icon)
            <svg class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $current['icon'] }}" />
            </svg>
        @endif
        <div class="min-w-0 flex-1">
            @if($title)<p data-slot="alert-title" class="mb-0.5 font-medium tracking-tight">{{ $title }}</p>@endif
            <div data-slot="alert-description">{{ $slot }}</div>
        </div>
        @if($dismissible)
            <button type="button" x-on:click="show = false" class="shrink-0 rounded-md p-1 opacity-70 transition-opacity hover:opacity-100 outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50" aria-label="{{ __('ui-kit::ui.ui_dismiss') }}">
                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        @endif
    </div>
</div>
