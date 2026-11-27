@props(['ratio' => '16 / 9'])

<div data-slot="aspect-ratio" style="aspect-ratio: {{ $ratio }}" {{ $attributes->merge(['class' => 'relative w-full overflow-hidden [&>img]:absolute [&>img]:inset-0 [&>img]:size-full [&>img]:object-cover']) }}>{{ $slot }}</div>
