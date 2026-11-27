@props([
    'direction' => 'horizontal',
])

@php
    $orientation = $direction === 'vertical' ? 'vertical' : 'horizontal';
    $config = ['orientation' => $orientation];
    $layoutClass = $orientation === 'vertical' ? 'flex-col' : 'flex-row';
@endphp

<div data-slot="resizable" data-orientation="{{ $orientation }}"
    x-data="uiResizable({{ \Illuminate\Support\Js::from($config) }})"
    {{ $attributes->merge(['class' => 'flex h-72 w-full overflow-hidden rounded-xl border bg-background ' . $layoutClass]) }}>
    {{ $slot }}

    @once
        @include('ui-kit::components.ui.resizable-script')
    @endonce
</div>
