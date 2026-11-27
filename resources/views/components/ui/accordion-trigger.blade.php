<h3 data-slot="accordion-header" class="flex">
    <button
        type="button"
        data-slot="accordion-trigger"
        x-bind:id="uid + '-trigger-' + itemValue"
        x-bind:aria-controls="uid + '-content-' + itemValue"
        x-bind:aria-expanded="isOpen(itemValue) ? 'true' : 'false'"
        x-on:click="toggle(itemValue)"
        x-on:keydown="focusTrigger($event)"
        {{ $attributes->merge(['class' => 'flex flex-1 items-start justify-between gap-4 rounded-md py-4 text-left text-sm font-medium text-foreground outline-none transition-all hover:underline focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none [&[aria-expanded=true]>svg]:rotate-180']) }}
    >
        {{ $slot }}
        <svg class="pointer-events-none size-4 shrink-0 translate-y-0.5 text-muted-foreground transition-transform duration-200 motion-reduce:transition-none" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
        </svg>
    </button>
</h3>
