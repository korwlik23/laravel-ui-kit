<button
    type="button"
    data-slot="collapsible-trigger"
    x-on:click="open = !open"
    x-bind:aria-expanded="open ? 'true' : 'false'"
    x-bind:aria-controls="uid + '-content'"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-between gap-4 rounded-md text-sm font-medium text-foreground outline-none transition-colors hover:underline focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none']) }}
>
    {{ $slot }}
</button>
