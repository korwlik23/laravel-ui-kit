{{-- shadcn DropdownMenuItem. Put an <svg> first in the slot for an icon. --}}
@props([
    'href' => null,
    'variant' => 'default',
    'shortcut' => null,
    'disabled' => false,
    'inset' => false,
])

@php
    $classes = 'relative flex w-full cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-left text-sm outline-none select-none hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground aria-disabled:pointer-events-none aria-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 [&_svg]:text-muted-foreground'
        . ($inset ? ' pl-8' : '')
        . ($variant === 'destructive'
            ? ' text-destructive hover:bg-destructive/10 hover:text-destructive focus:bg-destructive/10 focus:text-destructive dark:hover:bg-destructive/20 dark:focus:bg-destructive/20 [&_svg]:!text-destructive'
            : '');
    $tag = $href && ! $disabled ? 'a' : 'button';
@endphp

<{{ $tag }} @if($tag === 'a') href="{{ $href }}" @else type="button" @endif
    role="menuitem" tabindex="-1"
    data-slot="dropdown-menu-item"
    @if($disabled) aria-disabled="true" @endif
    {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
    @if($shortcut)<span data-slot="dropdown-menu-shortcut" class="ml-auto text-xs tracking-widest text-muted-foreground">{{ $shortcut }}</span>@endif
</{{ $tag }}>
