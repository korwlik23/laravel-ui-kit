@props(['value'])

<div
    role="tabpanel"
    data-slot="tabs-content"
    tabindex="0"
    x-bind:id="uid + '-panel-' + @js((string) $value)"
    x-bind:aria-labelledby="uid + '-tab-' + @js((string) $value)"
    x-show="value === @js((string) $value)"
    style="display: none"
    {{ $attributes->merge(['class' => 'flex-1 outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50']) }}
>
    {{ $slot }}
</div>
