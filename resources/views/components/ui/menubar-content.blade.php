@props(['name', 'label' => null])

<div data-slot="menubar-content" data-menubar-content="{{ $name }}" role="menu" @if($label) aria-label="{{ $label }}" @endif
     x-show="current === @js($name)" x-cloak style="display: none" x-transition.opacity.duration.100ms
     {{ $attributes->merge(['class' => 'absolute left-0 top-full z-50 mt-1 min-w-48 overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md']) }}>
    {{ $slot }}
</div>
