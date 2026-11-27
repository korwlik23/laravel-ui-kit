@props([
    'align' => 'center',
    'openDelay' => 700,
    'closeDelay' => 300,
    'href' => null,
    'id' => null,
])

@php
    $uid = $id ?: uniqid('hover-card-');
    $aligns = ['start' => 'left-0', 'center' => 'left-1/2 -translate-x-1/2', 'end' => 'right-0'];
    $open = (int) $openDelay;
    $close = (int) $closeDelay;
    $triggerClass = 'rounded-sm font-medium text-primary underline-offset-4 outline-none hover:underline focus-visible:ring-[3px] focus-visible:ring-ring/50';
@endphp

<div
    data-slot="hover-card"
    x-data="{ open: false, timer: null,
        show(delay) { clearTimeout(this.timer); this.timer = setTimeout(() => { this.open = true; }, delay); },
        hide(delay) { clearTimeout(this.timer); this.timer = setTimeout(() => { this.open = false; }, delay); } }"
    x-on:mouseenter="show({{ $open }})"
    x-on:mouseleave="hide({{ $close }})"
    x-on:focusin="show(0)"
    x-on:focusout="hide({{ $close }})"
    x-on:keydown.escape="clearTimeout(timer); open = false"
    {{ $attributes->merge(['class' => 'relative inline-block']) }}
>
    @if($href)
        <a href="{{ $href }}" aria-describedby="{{ $uid }}" class="{{ $triggerClass }}">{{ $trigger ?? '' }}</a>
    @else
        <span tabindex="0" aria-describedby="{{ $uid }}" class="{{ $triggerClass }}">{{ $trigger ?? '' }}</span>
    @endif

    <div
        id="{{ $uid }}"
        x-show="open"
        x-transition:enter="transition duration-150 ease-out motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition duration-100 ease-in motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none"
        class="absolute top-full z-50 mt-2 w-64 rounded-md border bg-popover p-4 text-popover-foreground shadow-md {{ $aligns[$align] ?? $aligns['center'] }}"
    >
        {{ $slot }}
    </div>
</div>
