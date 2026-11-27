@props(['heading' => null])

<div data-slot="command-group" data-command-group role="group" @if($heading) aria-label="{{ $heading }}" @endif {{ $attributes->merge(['class' => 'overflow-hidden p-1 text-foreground']) }}>
    @if($heading)
        <div role="presentation" class="px-2 py-1.5 text-xs font-medium text-muted-foreground">{{ $heading }}</div>
    @endif
    {{ $slot }}
</div>
