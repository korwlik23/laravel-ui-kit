<div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center">
    <button type="button"
            data-slot="message-scroller-button"
            x-show="showJump"
            x-on:click="toLatest(true)"
            {{ $attributes->class([
                'pointer-events-auto inline-flex h-8 items-center gap-1.5 rounded-full border bg-background px-3 text-xs font-medium text-foreground shadow-sm outline-none hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50',
            ]) }}>
        <svg class="size-3.5" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0 6-6m-6 6-6-6" />
        </svg>
        {{ __('ui-kit::ui.ui_scroll_to_latest') }}
    </button>
</div>
