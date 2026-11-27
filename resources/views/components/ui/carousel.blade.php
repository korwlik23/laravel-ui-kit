@props([
    'orientation' => 'horizontal',
    'height' => '16rem',
])

@php
    $vertical = $orientation === 'vertical';
    $js = fn ($value) => \Illuminate\Support\Js::from($value);
    $config = ['vertical' => $vertical, 'labels' => ['slide' => __('ui-kit::ui.ui_slide_of')]];
    $trackClass = $vertical
        ? 'flex flex-col gap-4 overflow-y-auto snap-y snap-mandatory'
        : 'flex gap-4 overflow-x-auto snap-x snap-mandatory';
    $buttonClass = 'absolute z-10 inline-flex size-8 items-center justify-center rounded-full border border-border bg-background shadow-xs transition-colors hover:bg-accent hover:text-accent-foreground outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50';
@endphp

<div data-slot="carousel" data-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
    x-data="uiCarousel({{ $js($config) }})" x-on:keydown="onKey($event)"
    role="region" aria-roledescription="{{ __('ui-kit::ui.ui_carousel_roledescription') }}"
    aria-label="{{ __('ui-kit::ui.ui_carousel') }}"
    {{ $attributes->merge(['class' => 'relative w-full']) }}>
    <div x-ref="track" tabindex="0" x-on:scroll.passive="sync()"
        class="relative {{ $trackClass }} rounded-xl outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
        @if($vertical) style="height: {{ $height }}" @endif>
        {{ $slot }}
    </div>

    <button type="button" x-on:click="prev()" x-bind:disabled="index <= 0"
        aria-label="{{ __('ui-kit::ui.ui_carousel_previous') }}"
        class="{{ $buttonClass }} {{ $vertical ? 'left-1/2 top-3 -translate-x-1/2' : 'left-3 top-1/2 -translate-y-1/2' }}">
        <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $vertical ? 'M5 15l7-7 7 7' : 'M15 19l-7-7 7-7' }}" />
        </svg>
    </button>
    <button type="button" x-on:click="next()" x-bind:disabled="index >= count - 1"
        aria-label="{{ __('ui-kit::ui.ui_carousel_next') }}"
        class="{{ $buttonClass }} {{ $vertical ? 'bottom-3 left-1/2 -translate-x-1/2' : 'right-3 top-1/2 -translate-y-1/2' }}">
        <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $vertical ? 'M19 9l-7 7-7-7' : 'M9 5l7 7-7 7' }}" />
        </svg>
    </button>

    @once
        @include('ui-kit::components.ui.carousel-script')
    @endonce
</div>
