@props(['shimmer' => false])

<span data-slot="marker-content" {{ $attributes->class(['min-w-0', 'animate-pulse motion-reduce:animate-none' => $shimmer]) }}>{{ $slot }}</span>
