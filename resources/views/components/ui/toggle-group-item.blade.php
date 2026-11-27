@props([
    'value',
    'disabled' => false,
])

@php
    $key = (string) $value;
    $class = 'inline-flex h-9 min-w-9 items-center justify-center gap-2 whitespace-nowrap rounded-md px-2 text-sm font-medium outline-none transition-[color,box-shadow] hover:bg-muted hover:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 aria-pressed:bg-accent aria-pressed:text-accent-foreground [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0';
@endphp

<button type="button"
        data-slot="toggle-group-item"
        data-value="{{ $key }}"
        x-bind:aria-pressed="isPressed(@js($key)) ? 'true' : 'false'"
        x-bind:data-state="isPressed(@js($key)) ? 'on' : 'off'"
        x-on:click="toggle(@js($key))"
        @disabled($disabled)
        {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</button>
