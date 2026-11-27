@props(['initials' => null])

<div data-slot="message-avatar"
     {{ $attributes->class(['flex size-8 shrink-0 items-center justify-center self-end overflow-hidden rounded-full bg-muted text-xs font-medium text-muted-foreground']) }}>
    @if($initials){{ $initials }}@else{{ $slot }}@endif
</div>
