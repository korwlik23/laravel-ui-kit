@props([
    'defaultSize' => null,
    'minSize' => 10,
])

<div data-slot="resizable-panel"
    @if($defaultSize !== null) data-default-size="{{ $defaultSize }}" @endif
    data-min-size="{{ $minSize }}"
    x-bind:style="'flex-basis: ' + sizeOf($el) + '%'"
    {{ $attributes->merge(['class' => 'min-h-0 min-w-0 shrink overflow-auto p-4']) }}>
    {{ $slot }}
</div>
