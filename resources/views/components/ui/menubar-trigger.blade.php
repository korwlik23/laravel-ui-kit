@props(['name'])

<button type="button" role="menuitem" data-slot="menubar-trigger" data-menubar-trigger data-menu="{{ $name }}" aria-haspopup="menu"
        x-bind:aria-expanded="current === @js($name)"
        x-on:click="current = current === @js($name) ? null : @js($name)"
        x-on:mouseenter="if (current) current = @js($name)"
        {{ $attributes->merge(['class' => 'flex cursor-default items-center rounded-sm px-3 py-1 text-sm font-medium outline-none select-none hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground aria-expanded:bg-accent aria-expanded:text-accent-foreground']) }}>
    {{ $slot }}
</button>
