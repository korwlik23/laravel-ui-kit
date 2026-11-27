@props(['name'])

<div data-slot="navigation-menu-content" data-navigation-content id="nav-{{ $name }}"
     x-show="current === @js($name)" x-cloak style="display: none" x-transition.opacity.duration.150ms
     {{ $attributes->merge(['class' => 'absolute left-0 top-full z-50 mt-1.5 w-max min-w-64 rounded-md border bg-popover p-2 text-popover-foreground shadow-md']) }}>
    {{ $slot }}
</div>
