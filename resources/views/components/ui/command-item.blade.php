@props(['value' => null])

@php
    $itemValue = $value ?? trim(strip_tags((string) $slot));
@endphp

<div role="option" aria-selected="false" data-slot="command-item" data-command-item data-value="{{ $itemValue }}" data-active="false"
     x-on:click="select($el)" x-on:mousemove="hover($el)"
     {{ $attributes->merge(['class' => 'relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-none select-none data-[active=true]:bg-accent data-[active=true]:text-accent-foreground [&_svg]:size-4 [&_svg]:shrink-0']) }}>
    {{ $slot }}
</div>
