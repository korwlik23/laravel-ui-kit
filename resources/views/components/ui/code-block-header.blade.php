@props([
    'filename' => null,
    'language' => null,
])

<div data-slot="code-block-header" class="flex min-h-9 items-center gap-2 border-b bg-muted px-3 py-1.5 text-xs text-muted-foreground">
    @if($filename)
        <span class="min-w-0 truncate font-mono text-foreground">{{ $filename }}</span>
    @endif
    @if($language)
        <span class="shrink-0 rounded bg-background px-1.5 py-0.5 font-medium uppercase tracking-wide">{{ $language }}</span>
    @endif
    <button type="button"
            x-on:click="copy()"
            class="ms-auto inline-flex h-7 shrink-0 items-center gap-1.5 rounded-md px-2 font-medium outline-none hover:bg-background hover:text-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50">
        <svg class="size-3.5" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
        </svg>
        <span x-text="copied ? copiedLabel : copyLabel">{{ __('ui-kit::ui.copy') }}</span>
    </button>
</div>
