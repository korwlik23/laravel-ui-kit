@props([
    'id' => 'alert-dialog',
])

@php
    $titleId = $id . '-title';
    $descriptionId = $id . '-description';
@endphp

<div
    x-data='{ open: false, opener: null,
        focusables() { return Array.from(this.$refs.panel.querySelectorAll("a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\"-1\"])")); },
        openAlertDialog() { if (this.open) return; this.opener = document.activeElement; this.open = true; this.$nextTick(() => { const target = this.$refs.panel.querySelector("[data-alert-cancel]") || this.focusables()[0]; if (target) target.focus(); }); },
        closeAlertDialog() { if (!this.open) return; this.open = false; this.$nextTick(() => { if (this.opener && typeof this.opener.focus === "function") this.opener.focus(); }); },
        trapFocus(event) { if (event.key !== "Tab") return; const items = this.focusables(); if (!items.length) return; const first = items[0]; const last = items[items.length - 1]; if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); } }
    }'
    x-on:open-alert-dialog.window="if ($event.detail?.id === @js($id)) openAlertDialog()"
    x-on:close-alert-dialog.window="if ($event.detail?.id === @js($id)) closeAlertDialog()"
    x-on:keydown.escape.window="if (open) closeAlertDialog()"
    {{ $attributes->only('class') }}
>
    @isset($trigger)<div x-on:click="openAlertDialog()" class="inline-block">{{ $trigger }}</div>@endisset

    <div
        x-show="open"
        x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        x-bind:aria-hidden="open ? 'false' : 'true'"
        style="display: none"
        class="fixed inset-0 z-50 overflow-y-auto"
    >
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/50"></div>
            <div
                x-ref="panel"
                x-show="open"
                x-transition:enter="transition duration-200 ease-out motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition duration-150 ease-in motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                x-on:keydown="trapFocus($event)"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="{{ $titleId }}"
                aria-describedby="{{ $descriptionId }}"
                class="relative z-10 grid w-full max-w-lg gap-4 rounded-lg border bg-background p-6 text-foreground shadow-lg"
            >
                <div class="flex flex-col gap-2 text-center sm:text-left">
                    <h2 id="{{ $titleId }}" class="text-lg font-semibold">@isset($title){{ $title }}@endisset</h2>
                    <p id="{{ $descriptionId }}" class="text-sm text-muted-foreground">@isset($description){{ $description }}@endisset</p>
                </div>
                @if(trim((string) $slot) !== '')
                    <div class="text-sm text-muted-foreground">{{ $slot }}</div>
                @endif
                @isset($footer)
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">{{ $footer }}</div>
                @endisset
            </div>
        </div>
    </div>
</div>
