@props(['inset' => false])

<div data-slot="dropdown-menu-label" role="presentation" {{ $attributes->merge(['class' => 'px-2 py-1.5 text-sm font-medium' . ($inset ? ' pl-8' : '')]) }}>{{ $slot }}</div>
