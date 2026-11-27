@props([
    'src' => null,
    'alt' => null,
    'fallback' => null,
    'size' => 'default',
])

@php
    $sizes = [
        'sm' => 'size-6 text-xs',
        'default' => 'size-8 text-sm',
        'lg' => 'size-10 text-base',
    ];
    // Initials from the first two words of the fallback name (e.g. "Jane Doe" -> "JD").
    $initials = collect(preg_split('/\s+/u', trim((string) $fallback), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

{{-- The image sits over the fallback and is hidden by Alpine when it fails to load, so the initials show through. --}}
<span data-slot="avatar" x-data="{ failed: false }" {{ $attributes->merge(['class' => 'relative flex shrink-0 overflow-hidden rounded-full ' . ($sizes[$size] ?? $sizes['default'])]) }}>
    <span data-slot="avatar-fallback" class="flex size-full items-center justify-center rounded-full bg-muted font-medium text-muted-foreground">{{ $initials }}</span>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt ?? $fallback ?? '' }}" data-slot="avatar-image" x-show="!failed" x-on:error="failed = true" class="absolute inset-0 size-full object-cover">
    @endif
</span>
