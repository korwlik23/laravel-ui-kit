@props([
    'id' => 'sheet',
    'side' => 'right',
])

@php
    $titleId = $id . '-title';
    $sides = [
        'top' => ['panel' => 'inset-x-0 top-0 max-h-[85vh] border-b', 'hidden' => '-translate-y-full', 'shown' => 'translate-y-0'],
        'bottom' => ['panel' => 'inset-x-0 bottom-0 max-h-[85vh] border-t', 'hidden' => 'translate-y-full', 'shown' => 'translate-y-0'],
        'left' => ['panel' => 'inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm', 'hidden' => '-translate-x-full', 'shown' => 'translate-x-0'],
        'right' => ['panel' => 'inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm', 'hidden' => 'translate-x-full', 'shown' => 'translate-x-0'],
    ];
    $config = $sides[$side] ?? $sides['right'];
@endphp

<div
    x-data='{ open: false, opener: null,
        focusables() { return Array.from(this.$refs.panel.querySelectorAll("a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\"-1\"])")); },
        openSheet() { if (this.open) return; this.opener = document.activeElement; this.open = true; this.$nextTick(() => { const first = this.focusables()[0]; if (first) first.focus(); }); },
        closeSheet() { if (!this.open) return; this.open = false; this.$nextTick(() => { if (this.opener && typeof this.opener.focus === "function") this.opener.focus(); }); },
        trapFocus(event) { if (event.key !== "Tab") return; const items = this.focusables(); if (!items.length) return; const first = items[0]; const last = items[items.length - 1]; if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); } }
    }'
    x-on:open-sheet.window="if ($event.detail?.id === @js($id)) openSheet()"
    x-on:close-sheet.window="if ($event.detail?.id === @js($id)) closeSheet()"
    x-on:keydown.escape.window="if (open) closeSheet()"
    {{ $attributes->only('class') }}
>
    @isset($trigger)<div x-on:click="openSheet()" class="inline-block">{{ $trigger }}</div>@endisset

    <div
        x-show="open"
        x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        x-on:click.self="closeSheet()"
        x-bind:aria-hidden="open ? 'false' : 'true'"
        style="display: none"
        class="fixed inset-0 z-50 bg-black/50"
    >
        <div
            x-ref="panel"
            x-show="open"
            x-transition:enter="transition ease-in-out duration-300 motion-reduce:transition-none"
            x-transition:enter-start="{{ $config['hidden'] }}"
            x-transition:enter-end="{{ $config['shown'] }}"
            x-transition:leave="transition ease-in-out duration-200 motion-reduce:transition-none"
            x-transition:leave-start="{{ $config['shown'] }}"
            x-transition:leave-end="{{ $config['hidden'] }}"
            x-on:keydown="trapFocus($event)"
            role="dialog"
            aria-modal="true"
            data-side="{{ $side }}"
            @isset($title) aria-labelledby="{{ $titleId }}" @else aria-label="{{ __('ui-kit::ui.ui_sheet') }}" @endisset
            class="fixed z-50 flex flex-col gap-4 overflow-y-auto bg-background text-foreground shadow-lg {{ $config['panel'] }}"
        >
            <div class="flex flex-col gap-1.5 p-4 pr-12">
                @isset($title)<h2 id="{{ $titleId }}" class="font-semibold text-foreground">{{ $title }}</h2>@endisset
                @isset($description)<p class="text-sm text-muted-foreground">{{ $description }}</p>@endisset
            </div>
            <button
                type="button"
                x-on:click="closeSheet()"
                aria-label="{{ __('ui-kit::ui.ui_close') }}"
                class="absolute right-4 top-4 rounded-xs p-1 text-muted-foreground opacity-70 outline-none transition-opacity hover:opacity-100 focus-visible:ring-[3px] focus-visible:ring-ring/50 motion-reduce:transition-none"
            >
                <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="min-h-0 flex-1 px-4">{{ $slot }}</div>
            @isset($footer)
                <div class="mt-auto flex flex-col gap-2 p-4">{{ $footer }}</div>
            @endisset
        </div>
    </div>
</div>
