@props(['align' => 'inline-start'])

@php
    $end = $align === 'inline-end';
@endphp

<div data-slot="input-group-addon"
     data-align="{{ $end ? 'inline-end' : 'inline-start' }}"
     {{ $attributes->merge(['class' => 'flex h-auto cursor-text select-none items-center justify-center gap-2 px-3 py-1.5 text-sm font-medium text-muted-foreground [&>svg]:size-4 ' . ($end ? 'order-last' : 'order-first')]) }}>
    {{ $slot }}
</div>
