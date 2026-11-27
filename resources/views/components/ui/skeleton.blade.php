@props([
    'lines' => 1,
    'height' => 'h-4',
    'width' => 'w-full',
    'label' => null,
])

@php
    $lineCount = max(1, min(10, (int) $lines));
    $statusId = 'skeleton-status-' . uniqid();
    $statusLabel = $label ?: __('ui-kit::ui.ui_loading');
@endphp

<div data-slot="skeleton" aria-busy="true" aria-describedby="{{ $statusId }}" {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <div aria-hidden="true" class="space-y-2">
        @for($line = 0; $line < $lineCount; $line++)
            <div class="{{ $height }} {{ $line === $lineCount - 1 ? 'w-3/4' : $width }} motion-safe:animate-pulse rounded-md bg-accent"></div>
        @endfor
    </div>
    <span id="{{ $statusId }}" role="status" class="sr-only">{{ $statusLabel }}</span>
</div>
