{{-- Lines are drawn either side of the label (no background mask), so it works on any surface: page, card or popover. --}}
<div role="separator"
     data-slot="field-separator"
     {{ $attributes->merge(['class' => 'flex h-5 items-center gap-2 text-sm']) }}>
    <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
    @if(! $slot->isEmpty())
        <span class="shrink-0 text-muted-foreground">{{ $slot }}</span>
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
    @endif
</div>
