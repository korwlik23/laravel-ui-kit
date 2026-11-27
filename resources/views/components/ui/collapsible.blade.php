@props([
    'open' => false,
    'id' => null,
])

@php
    $uid = $id ?: uniqid('collapsible-');
@endphp

<div
    data-slot="collapsible"
    x-data="{ open: @js((bool) $open), uid: @js($uid) }"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    {{ $slot }}
</div>
