{{--
    shadcn Dialog. Open with the `trigger` slot, `openDialog()` from inside, or
    window.dispatchEvent(new CustomEvent('open-dialog', { detail: { id } })). Close with `close-dialog` / `closeDialog()`.
--}}
@props([
    'id' => 'dialog',
    'title' => null,
    'description' => null,
    'size' => 'md',
])

@php
    $sizes = ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-lg', 'lg' => 'sm:max-w-2xl', 'xl' => 'sm:max-w-4xl'];
    $titleId = $id . '-title';
    $descriptionId = $id . '-description';
@endphp

<div data-slot="dialog" x-data='{ open: false, opener: null,
        focusables() { return Array.from(this.$refs.panel.querySelectorAll("a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\"-1\"])")); },
        openDialog() { if (this.open) return; this.opener = document.activeElement; this.open = true; this.$nextTick(() => { const first = this.focusables()[0]; if (first) first.focus(); }); },
        closeDialog() { if (!this.open) return; this.open = false; this.$nextTick(() => { if (this.opener && typeof this.opener.focus === "function") this.opener.focus(); }); },
        trapFocus(event) { if (event.key !== "Tab") return; const items = this.focusables(); if (!items.length) return; const first = items[0]; const last = items[items.length - 1]; if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); } }
    }'
     x-on:open-dialog.window="if ($event.detail?.id === @js($id)) openDialog()"
     x-on:close-dialog.window="if ($event.detail?.id === @js($id)) closeDialog()"
     x-on:keydown.escape.window="if (open) closeDialog()"
     {{ $attributes->only('class') }}>
    @isset($trigger)<div data-slot="dialog-trigger" x-on:click="openDialog()" class="inline-block">{{ $trigger }}</div>@endisset

    <div data-slot="dialog-overlay" x-show="open" x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak x-on:click.self="closeDialog()" x-bind:aria-hidden="!open" style="display: none" class="fixed inset-0 z-50 overflow-y-auto bg-black/50 motion-reduce:transition-none">
        <div class="pointer-events-none flex min-h-full items-center justify-center p-4">
            <div x-ref="panel" x-show="open"
                 x-transition:enter="transition duration-200 ease-out motion-reduce:transition-none"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition duration-150 ease-in motion-reduce:transition-none"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 x-on:keydown="trapFocus($event)"
                 role="dialog" aria-modal="true"
                 @if($title || isset($header)) aria-labelledby="{{ $titleId }}" @else aria-label="{{ __('ui-kit::ui.ui_dialog') }}" @endif
                 @if($description) aria-describedby="{{ $descriptionId }}" @endif
                 data-slot="dialog-content"
                 class="pointer-events-auto relative grid w-full {{ $sizes[$size] ?? $sizes['md'] }} max-w-[calc(100%-2rem)] gap-4 rounded-lg border bg-background p-6 shadow-lg">
                @if($title || $description || isset($header))
                    <div data-slot="dialog-header" class="flex flex-col gap-2 pr-8 text-center sm:text-left">
                        @if(isset($header))
                            {{ $header }}
                        @else
                            <h2 id="{{ $titleId }}" data-slot="dialog-title" class="text-lg leading-none font-semibold">{{ $title }}</h2>
                            @if($description)<p id="{{ $descriptionId }}" data-slot="dialog-description" class="text-sm text-muted-foreground">{{ $description }}</p>@endif
                        @endif
                    </div>
                @endif
                <div data-slot="dialog-body" class="text-sm">{{ $slot }}</div>
                @isset($footer)<div data-slot="dialog-footer" class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">{{ $footer }}</div>@endisset
                <button type="button" data-slot="dialog-close" x-on:click="closeDialog()" class="absolute top-4 right-4 rounded-xs opacity-70 transition-opacity outline-none hover:opacity-100 focus-visible:ring-[3px] focus-visible:ring-ring/50 [&_svg]:size-4" aria-label="{{ __('ui-kit::ui.ui_close') }}">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    </div>
</div>
