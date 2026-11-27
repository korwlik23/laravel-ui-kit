@props([
    'align' => 'center',
    'side' => 'bottom',
    'id' => null,
])

@php
    $uid = $id ?: uniqid('popover-');
    $sides = [
        'top' => 'bottom-full mb-2',
        'bottom' => 'top-full mt-2',
        'left' => 'right-full mr-2',
        'right' => 'left-full ml-2',
    ];
    $vertical = in_array($side, ['top', 'bottom'], true);
    $aligns = $vertical
        ? ['start' => 'left-0', 'center' => 'left-1/2 -translate-x-1/2', 'end' => 'right-0']
        : ['start' => 'top-0', 'center' => 'top-1/2 -translate-y-1/2', 'end' => 'bottom-0'];
@endphp

<div
    data-slot="popover"
    x-data="{ open: false }"
    x-on:click.outside="open = false"
    x-on:keydown.escape="if (open) { open = false; $refs.trigger.focus(); }"
    {{ $attributes->merge(['class' => 'relative inline-block']) }}
>
    <button
        type="button"
        x-ref="trigger"
        x-on:click="open = !open"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        aria-haspopup="dialog"
        aria-controls="{{ $uid }}"
        class="inline-flex h-9 items-center justify-center gap-2 rounded-md border bg-background px-4 py-2 text-sm font-medium shadow-xs outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 motion-reduce:transition-none"
    >{{ $trigger ?? '' }}</button>

    <div
        id="{{ $uid }}"
        x-show="open"
        x-transition:enter="transition duration-150 ease-out motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition duration-100 ease-in motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        role="dialog"
        style="display: none"
        class="absolute z-50 w-72 origin-top rounded-md border bg-popover p-4 text-popover-foreground shadow-md outline-none {{ $sides[$side] ?? $sides['bottom'] }} {{ $aligns[$align] ?? $aligns['center'] }}"
    >
        {{ $slot }}
    </div>
</div>
