@props([
    'pressed' => false,
    'variant' => 'default',
    'size' => 'default',
    'name' => null,
    'value' => 'on',
    'disabled' => false,
])

@php
    $isPressed = filter_var($pressed, FILTER_VALIDATE_BOOLEAN);
    $base = 'inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 aria-pressed:bg-accent aria-pressed:text-accent-foreground [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0';
    $variants = [
        'default' => 'bg-transparent hover:bg-muted hover:text-muted-foreground',
        'outline' => 'border border-input bg-transparent shadow-xs hover:bg-accent hover:text-accent-foreground',
    ];
    $sizes = [
        'sm' => 'h-8 min-w-8 px-1.5',
        'default' => 'h-9 min-w-9 px-2',
        'lg' => 'h-10 min-w-10 px-2.5',
    ];
    $class = implode(' ', [$base, $variants[$variant] ?? $variants['default'], $sizes[$size] ?? $sizes['default']]);
@endphp

{{-- The wrapper keeps Alpine state beside the optional hidden input; display:contents leaves the button as the layout box. --}}
<div x-data="{ pressed: {{ $isPressed ? 'true' : 'false' }} }" class="contents">
    <button type="button"
            data-slot="toggle"
            data-variant="{{ $variant === 'outline' ? 'outline' : 'default' }}"
            data-size="{{ $size }}"
            data-state="{{ $isPressed ? 'on' : 'off' }}"
            aria-pressed="{{ $isPressed ? 'true' : 'false' }}"
            x-bind:aria-pressed="pressed ? 'true' : 'false'"
            x-bind:data-state="pressed ? 'on' : 'off'"
            x-on:click="pressed = ! pressed"
            @disabled($disabled)
            {{ $attributes->merge(['class' => $class]) }}>
        {{ $slot }}
    </button>
    @if($name)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}" @disabled(! $isPressed) x-bind:disabled="! pressed">
    @endif
</div>
