@props(['value'])

<button
    type="button"
    role="tab"
    data-slot="tabs-trigger"
    x-bind:id="uid + '-tab-' + @js((string) $value)"
    x-bind:aria-controls="uid + '-panel-' + @js((string) $value)"
    x-bind:aria-selected="value === @js((string) $value) ? 'true' : 'false'"
    x-bind:tabindex="value === @js((string) $value) ? 0 : -1"
    x-bind:data-state="value === @js((string) $value) ? 'active' : 'inactive'"
    x-on:click="value = @js((string) $value)"
    x-on:keydown="move($event)"
    {{ $attributes->merge(['class' => 'inline-flex h-[calc(100%-1px)] flex-1 items-center justify-center gap-1.5 whitespace-nowrap rounded-md border border-transparent px-2 py-1 text-sm font-medium text-muted-foreground outline-none transition-[color,box-shadow] hover:text-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm']) }}
>
    {{ $slot }}
</button>
