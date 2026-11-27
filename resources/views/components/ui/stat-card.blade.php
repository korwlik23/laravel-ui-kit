@props([
    'label' => '',
    'value' => '',
    'color' => 'default',
    'icon' => null,
    'trend' => null,
    'trendUp' => true,
])

@php
    // Legacy colour names map onto shadcn/starter tokens; the prop name is kept for callers.
    $tones = [
        'default' => 'primary', 'primary' => 'primary',
        'indigo' => 'info', 'info' => 'info',
        'emerald' => 'success', 'success' => 'success',
        'amber' => 'warning', 'warning' => 'warning',
        'red' => 'destructive', 'danger' => 'destructive', 'destructive' => 'destructive',
    ];
    $tone = $tones[$color] ?? 'primary';
    $valueColors = [
        'primary' => 'text-primary',
        'info' => 'text-info',
        'success' => 'text-success',
        'warning' => 'text-warning',
        'destructive' => 'text-destructive',
    ];
    $trendColors = [
        'up' => 'text-success',
        'down' => 'text-destructive',
    ];
    $trendTone = $trendUp ? 'up' : 'down';
@endphp

<div data-slot="stat-card" {{ $attributes->merge(['class' => 'rounded-xl border bg-card p-5 text-card-foreground shadow-sm']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1">
            <p class="mb-1 text-sm text-muted-foreground">{{ $label }}</p>
            <p class="text-3xl font-semibold tracking-tight tabular-nums {{ $valueColors[$tone] }}">{{ $value }}</p>
            @if($trend)<p class="mt-1.5 text-xs font-medium {{ $trendColors[$trendTone] }}"><span aria-hidden="true">{{ $trendUp ? '↑' : '↓' }}</span> {{ $trend }}</p>@endif
        </div>
        @if($icon)<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-muted"><svg class="h-5 w-5 text-muted-foreground" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}" /></svg></div>@endif
    </div>
    {{ $slot }}
</div>
