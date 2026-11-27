@props([
    'orientation' => 'horizontal',
    'label' => null,
])

@php
    $vertical = $orientation === 'vertical';
    $layout = $vertical ? 'flex-col gap-0' : 'flex-row gap-0';
    $joined = $vertical
        ? '[&>*:not(:first-child)]:rounded-t-none [&>*:not(:first-child)]:border-t-0 [&>*:not(:last-child)]:rounded-b-none'
        : '[&>*:not(:first-child)]:rounded-l-none [&>*:not(:first-child)]:border-l-0 [&>*:not(:last-child)]:rounded-r-none';
    $focus = '[&>*:focus-visible]:relative [&>*:focus-visible]:z-10';
@endphp

<div role="group"
     data-slot="button-group"
     data-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}"
     @if($label) aria-label="{{ $label }}" @endif
     {{ $attributes->merge(['class' => 'inline-flex w-fit items-stretch ' . $layout . ' ' . $joined . ' ' . $focus]) }}>
    {{ $slot }}
</div>
