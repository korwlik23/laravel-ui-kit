@props([
    'title' => '',
    'description' => null,
    'back' => null,
])

<div data-slot="page-header" {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div>
        @if($back)
            <a href="{{ $back }}" class="mb-2 inline-flex items-center gap-1.5 rounded-sm text-sm text-muted-foreground transition-colors outline-none hover:text-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50">
                <svg class="h-3.5 w-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                {{ __('ui-kit::ui.back') }}
            </a>
        @endif
        <h1 class="text-xl font-semibold tracking-tight text-foreground">{{ $title }}</h1>
        @if($description)<p class="mt-1 text-sm text-muted-foreground">{{ $description }}</p>@endif
    </div>
    @isset($actions)<div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>@endisset
</div>
