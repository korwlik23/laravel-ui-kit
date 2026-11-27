@props([
    'state' => 'done',
    'size' => 'default',
    'orientation' => 'horizontal',
])

@php
    $busy = in_array($state, ['uploading', 'processing'], true);
    $sizes = [
        'default' => 'p-3 gap-3',
        'sm' => 'p-2 gap-2',
        'xs' => 'p-1.5 gap-1.5',
    ];
@endphp

<div data-slot="attachment"
     data-state="{{ $state }}"
     data-size="{{ $size }}"
     data-orientation="{{ $orientation }}"
     @if($busy) aria-busy="true" @endif
     {{ $attributes->class([
         'group/attachment relative flex min-w-0 rounded-xl border bg-card text-card-foreground shadow-xs',
         $sizes[$size] ?? $sizes['default'],
         $orientation === 'vertical' ? 'flex-col' : 'flex-row items-center',
         'border-destructive/50 bg-destructive/5' => $state === 'error',
     ]) }}>
    {{ $slot }}
</div>
