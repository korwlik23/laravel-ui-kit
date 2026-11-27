@props(['direction' => 'ltr'])

@php
    $dir = $direction === 'rtl' ? 'rtl' : 'ltr';
@endphp

<div data-slot="direction" data-direction="{{ $dir }}" dir="{{ $dir }}" {{ $attributes->class(['min-w-0']) }}>
    {{ $slot }}
</div>
