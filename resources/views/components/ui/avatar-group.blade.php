@props(['count' => 0])

<div data-slot="avatar-group" {{ $attributes->merge(['class' => 'flex -space-x-2 *:data-[slot=avatar]:ring-2 *:data-[slot=avatar]:ring-background']) }}>
    {{ $slot }}
    @if($count > 0)
        <span data-slot="avatar-group-count" class="relative flex size-8 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-muted-foreground ring-2 ring-background">+{{ $count }}</span>
    @endif
</div>
