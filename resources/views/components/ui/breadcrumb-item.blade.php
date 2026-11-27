@props([
    'href' => null,
    'current' => false,
])

<li data-slot="breadcrumb-item" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }}>
    @if($current)
        <span role="link" aria-disabled="true" aria-current="page" data-slot="breadcrumb-page" class="font-normal text-foreground">{{ $slot }}</span>
    @elseif($href)
        <a href="{{ $href }}" data-slot="breadcrumb-link" class="rounded-sm transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">{{ $slot }}</a>
    @else
        <span data-slot="breadcrumb-text">{{ $slot }}</span>
    @endif
</li>
