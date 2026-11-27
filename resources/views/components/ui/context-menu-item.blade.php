@props(['variant' => 'default', 'disabled' => false])

@php
    $tone = $variant === 'danger'
        ? 'text-destructive focus:bg-destructive/10 focus:text-destructive hover:bg-destructive/10'
        : 'focus:bg-accent focus:text-accent-foreground hover:bg-accent hover:text-accent-foreground';
@endphp

<button type="button" role="menuitem" data-slot="context-menu-item" @disabled($disabled) x-on:click="close(true)"
        {{ $attributes->merge(['class' => 'relative flex w-full cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-left text-sm outline-none select-none disabled:pointer-events-none disabled:opacity-50 [&_svg]:size-4 [&_svg]:shrink-0 ' . $tone]) }}>
    {{ $slot }}
</button>
