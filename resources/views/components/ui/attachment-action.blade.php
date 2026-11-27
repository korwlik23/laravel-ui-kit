@props([
    'label',
    'type' => 'button',
    'disabled' => false,
])

<button type="{{ $type }}"
        data-slot="attachment-action"
        aria-label="{{ $label }}"
        @disabled($disabled)
        {{ $attributes->class([
            'inline-flex size-6 shrink-0 items-center justify-center rounded-md text-muted-foreground outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none',
        ]) }}>
    @if($slot->isEmpty())
        <svg class="size-3.5" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    @else
        {{ $slot }}
    @endif
</button>
