@props([
    'title' => null,
    'message' => null,
    'time' => null,
    'unread' => false,
    'href' => null,
    'dismissible' => false,
])

<article data-slot="notification" @if($dismissible) x-data="{ show: true }" x-show="show" @endif role="status" aria-live="polite" aria-atomic="true" {{ $attributes->merge(['class' => 'rounded-xl border bg-card p-4 text-card-foreground shadow-sm']) }}>
    <div class="flex items-start gap-3">
        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $unread ? 'bg-info' : 'bg-border' }}" aria-hidden="true"></span>
        <div class="min-w-0 flex-1">
            @if($href)<a href="{{ $href }}" class="block rounded-md outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">@endif
                <div class="flex flex-wrap items-center gap-2">
                    @if($title)<h3 class="font-semibold">{{ $title }}</h3>@endif
                    @if($unread)<span class="rounded-md border border-info/20 bg-info/10 px-2 py-0.5 text-xs font-medium text-info">{{ __('ui-kit::ui.ui_new') }}</span>@endif
                </div>
                @if($message || $slot)<p class="mt-1 text-sm text-muted-foreground">{{ $message ?: $slot }}</p>@endif
                @if($time)<p class="mt-2 text-xs text-muted-foreground">{{ $time }}</p>@endif
            @if($href)</a>@endif
        </div>
        @if($dismissible)
            <button type="button" x-on:click="show = false" class="shrink-0 rounded-md p-1 text-muted-foreground opacity-70 transition-opacity hover:opacity-100 hover:text-foreground outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50" aria-label="{{ __('ui-kit::ui.ui_dismiss') }}">
                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        @endif
    </div>
</article>
