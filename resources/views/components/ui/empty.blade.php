@props([
    'title' => null,
    'description' => null,
    'icon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4',
])

<div role="status" data-slot="empty" {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-4 rounded-lg border border-dashed px-6 py-12 text-center text-balance']) }}>
    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-muted">
        <svg class="h-6 w-6 text-muted-foreground" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}" /></svg>
    </div>
    <div class="flex max-w-sm flex-col items-center gap-1.5">
        <p class="text-lg font-medium tracking-tight">{{ $title ?: __('ui-kit::ui.no_data') }}</p>
        @if($description)<p class="text-sm text-muted-foreground">{{ $description }}</p>@endif
    </div>
    @isset($action)<div>{{ $action }}</div>@endisset
</div>
