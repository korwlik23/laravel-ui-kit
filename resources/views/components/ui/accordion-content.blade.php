<div
    data-slot="accordion-content"
    role="region"
    x-bind:id="uid + '-content-' + itemValue"
    x-bind:aria-labelledby="uid + '-trigger-' + itemValue"
    x-show="isOpen(itemValue)"
    x-transition:enter="transition duration-200 ease-out motion-reduce:transition-none"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition duration-150 ease-in motion-reduce:transition-none"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none"
    {{ $attributes->merge(['class' => 'overflow-hidden text-sm text-muted-foreground']) }}
>
    <div class="pb-4">{{ $slot }}</div>
</div>
