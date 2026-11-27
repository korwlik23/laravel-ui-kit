@props([
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'value' => 50,
    'range' => false,
    'valueEnd' => null,
    'unit' => '',
    'disabled' => false,
])

@php
    $isRange = filter_var($range, FILTER_VALIDATE_BOOLEAN);
    $name = (string) $attributes->get('name', '');
    $fieldName = $isRange && $name !== '' && ! str_ends_with($name, '[]') ? $name . '[]' : $name;
    $lo = (float) $value;
    $hi = (float) ($valueEnd ?? $max);
    $unitText = (string) $unit;
    $bounds = 'min: ' . (float) $min . ', max: ' . (float) $max;
    $pct = 'pct(x) { return (x - this.min) / (this.max - this.min) * 100; }';
    $track = 'absolute inset-x-0 top-1/2 h-1.5 -translate-y-1/2 rounded-full bg-muted';
    $fill = 'absolute top-1/2 h-1.5 -translate-y-1/2 rounded-full bg-primary';
    $thumb = '[&::-webkit-slider-runnable-track]:h-4 [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent '
        . '[&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border [&::-webkit-slider-thumb]:border-primary [&::-webkit-slider-thumb]:bg-background [&::-webkit-slider-thumb]:shadow-sm '
        . '[&::-moz-range-thumb]:size-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border [&::-moz-range-thumb]:border-primary [&::-moz-range-thumb]:bg-background [&::-moz-range-thumb]:shadow-sm '
        . 'focus-visible:[&::-webkit-slider-thumb]:ring-[3px] focus-visible:[&::-webkit-slider-thumb]:ring-ring/50 focus-visible:[&::-moz-range-thumb]:ring-[3px] focus-visible:[&::-moz-range-thumb]:ring-ring/50';
    $input = 'h-4 w-full cursor-pointer appearance-none bg-transparent outline-none disabled:cursor-not-allowed disabled:opacity-50 ' . $thumb;
    $rangeInput = 'pointer-events-none absolute inset-0 w-full appearance-none bg-transparent outline-none [&::-webkit-slider-thumb]:pointer-events-auto [&::-moz-range-thumb]:pointer-events-auto disabled:opacity-50 ' . $thumb;
@endphp

@if(! $isRange)
    <div data-slot="slider"
         data-orientation="horizontal"
         x-data="{ v: {{ $lo }}, {{ $bounds }}, {{ $pct }} }"
         {{ $attributes->only('class')->merge(['class' => 'relative flex h-4 w-full touch-none items-center select-none']) }}>
        <div aria-hidden="true" class="{{ $track }}"></div>
        <div aria-hidden="true" class="{{ $fill }}" x-bind:style="'left:0;width:' + pct(v) + '%'"></div>
        <input type="range"
               min="{{ $min }}"
               max="{{ $max }}"
               step="{{ $step }}"
               value="{{ $lo }}"
               @if($fieldName !== '') name="{{ $fieldName }}" @endif
               aria-valuetext="{{ $lo . $unitText }}"
               x-model.number="v"
               x-bind:aria-valuetext="v + @js($unitText)"
               @disabled($disabled)
               {{ $attributes->except(['class', 'name'])->merge(['class' => 'relative z-10 ' . $input]) }}>
    </div>
@else
    <div data-slot="slider"
         data-orientation="horizontal"
         data-range="true"
         x-data="{ lo: {{ $lo }}, hi: {{ $hi }}, {{ $bounds }}, {{ $pct }} }"
         {{ $attributes->only('class')->merge(['class' => 'relative flex h-4 w-full touch-none items-center select-none']) }}>
        <div aria-hidden="true" class="{{ $track }}"></div>
        <div aria-hidden="true" class="{{ $fill }}" x-bind:style="'left:' + pct(lo) + '%;width:' + (pct(hi) - pct(lo)) + '%'"></div>
        <input type="range"
               min="{{ $min }}"
               max="{{ $max }}"
               step="{{ $step }}"
               value="{{ $lo }}"
               @if($fieldName !== '') name="{{ $fieldName }}" @endif
               aria-label="{{ __('ui-kit::ui.ui_slider_start') }}"
               aria-valuetext="{{ $lo . $unitText }}"
               x-bind:value="lo"
               x-on:input="lo = Math.min(Number($event.target.value), hi); $event.target.value = lo"
               @disabled($disabled)
               class="{{ $rangeInput }} z-10">
        <input type="range"
               min="{{ $min }}"
               max="{{ $max }}"
               step="{{ $step }}"
               value="{{ $hi }}"
               @if($fieldName !== '') name="{{ $fieldName }}" @endif
               aria-label="{{ __('ui-kit::ui.ui_slider_end') }}"
               aria-valuetext="{{ $hi . $unitText }}"
               x-bind:value="hi"
               x-on:input="hi = Math.max(Number($event.target.value), lo); $event.target.value = hi"
               @disabled($disabled)
               class="{{ $rangeInput }} z-20">
    </div>
@endif
