@props(['name'])

<button type="button" data-slot="navigation-menu-trigger" data-navigation-trigger="{{ $name }}" aria-controls="nav-{{ $name }}"
        x-bind:aria-expanded="current === @js($name)"
        x-on:mouseenter="open(@js($name))"
        x-on:click="open(@js($name))"
        {{ $attributes->merge(['class' => 'group inline-flex h-9 w-max items-center justify-center gap-1 rounded-md bg-background px-4 py-2 text-sm font-medium outline-none hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-expanded:bg-accent/50']) }}>
    {{ $slot }}
    <svg class="size-3 transition-transform duration-200 group-aria-expanded:rotate-180 motion-reduce:transition-none" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
</button>
