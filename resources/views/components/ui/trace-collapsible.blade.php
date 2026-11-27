@props(['defaultOpen' => false])

@php
    $id = 'trace-'.\Illuminate\Support\Str::random(8);
@endphp

<div data-slot="trace-collapsible"
     x-data="{ open: @js((bool) $defaultOpen) }"
     {{ $attributes->class(['flex flex-col']) }}>
    <button type="button"
            id="{{ $id }}-trigger"
            aria-controls="{{ $id }}-content"
            :aria-expanded="open.toString()"
            x-on:click="open = ! open"
            class="flex w-full min-w-0 items-center gap-2 rounded-md text-start outline-none hover:bg-accent focus-visible:ring-[3px] focus-visible:ring-ring/50">
        <span class="flex min-w-0 flex-1">{{ $trigger }}</span>
        <svg class="me-2 size-4 shrink-0 text-muted-foreground transition-transform motion-reduce:transition-none"
             aria-hidden="true"
             focusable="false"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             viewBox="0 0 24 24"
             :class="open ? 'rotate-180' : ''">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>
    <div id="{{ $id }}-content"
         x-show="open"
         class="ms-6 border-s ps-3 py-1 text-sm text-muted-foreground">
        {{ $slot }}
    </div>
</div>
