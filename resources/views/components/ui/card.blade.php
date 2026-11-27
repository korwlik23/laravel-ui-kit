@props([
    'title' => null,
    'description' => null,
    'noPadding' => false,
])

@php
    $rootPadding = $noPadding ? 'py-0' : 'py-6';
@endphp

<div data-slot="card" {{ $attributes->merge(['class' => 'flex flex-col gap-6 rounded-xl border bg-card text-card-foreground shadow-sm ' . $rootPadding]) }}>
    @if($title || isset($header))
        <div data-slot="card-header" class="flex items-start justify-between gap-4 px-6">
            @if(isset($header))
                {{ $header }}
            @else
                <div class="flex min-w-0 flex-col gap-1.5">
                    <h3 data-slot="card-title" class="leading-none font-semibold">{{ $title }}</h3>
                    @if($description)<p data-slot="card-description" class="text-sm text-muted-foreground">{{ $description }}</p>@endif
                </div>
            @endif
            @isset($actions)<div data-slot="card-action" class="flex shrink-0 items-center gap-2">{{ $actions }}</div>@endisset
        </div>
    @endif
    <div data-slot="card-content" @class(['px-6' => !$noPadding])>{{ $slot }}</div>
    @isset($footer)<div data-slot="card-footer" class="flex items-center px-6">{{ $footer }}</div>@endisset
</div>
