@props(['variant' => 'default'])

@if($variant === 'separator')
    <div data-slot="marker" data-variant="separator" {{ $attributes->class(['flex w-full items-center gap-3 text-xs font-medium text-muted-foreground']) }}>
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
        <span class="shrink-0">{{ $slot }}</span>
        <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
    </div>
@else
    <div data-slot="marker"
         data-variant="{{ $variant }}"
         {{ $attributes->class([
             'flex min-w-0 items-center gap-2 text-sm text-muted-foreground',
             'border-b py-2' => $variant === 'border',
             'py-1' => $variant !== 'border',
         ]) }}>
        {{ $slot }}
    </div>
@endif
