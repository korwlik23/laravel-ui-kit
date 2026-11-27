@props(['orientation' => 'vertical'])

@php
    $vertical = $orientation === 'vertical';
@endphp

<div role="separator"
     aria-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
     data-slot="button-group-separator"
     data-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
     {{ $attributes->merge(['class' => ($vertical ? 'w-px self-stretch' : 'h-px w-auto self-stretch') . ' shrink-0 bg-input']) }}></div>
