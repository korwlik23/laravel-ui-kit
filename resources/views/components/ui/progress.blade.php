@props([
    'value' => 0,
    'max' => 100,
    'label' => null,
])

@php
    $max = $max > 0 ? (float) $max : 100.0;
    $now = max(0.0, min($max, (float) $value));
    $percent = round($now / $max * 100, 2);
@endphp

<div role="progressbar" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-valuenow="{{ $now }}" @if($label) aria-label="{{ $label }}" @endif data-slot="progress" {{ $attributes->merge(['class' => 'relative h-2 w-full overflow-hidden rounded-full bg-primary/20']) }}>
    <div data-slot="progress-indicator" class="h-full bg-primary transition-all motion-reduce:transition-none" style="width: {{ $percent }}%"></div>
</div>
