{{--
    shadcn Drawer: a panel that slides up from the bottom edge (side panels are x-ui.sheet).
    Open with the `trigger` slot, `openDrawer()`, or the window event `open-drawer` with { detail: { id } }.
--}}
@props([
    'id' => 'drawer',
    'title' => null,
    'description' => null,
])

@php
    $titleId = $id . '-title';
    $descriptionId = $id . '-description';
@endphp

<div
    data-slot="drawer"
    x-data='{ open: false, opener: null,
        focusables() { return Array.from(this.$refs.panel.querySelectorAll("a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\"-1\"])")); },
        openDrawer() { if (this.open) return; this.opener = document.activeElement; this.open = true; this.$nextTick(() => { const first = this.focusables()[0]; if (first) first.focus(); }); },
        closeDrawer() { if (!this.open) return; this.open = false; this.$nextTick(() => { if (this.opener && typeof this.opener.focus === "function") this.opener.focus(); }); },
        trapFocus(event) { if (event.key !== "Tab") return; const items = this.focusables(); if (!items.length) return; const first = items[0]; const last = items[items.length - 1]; if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); } }
    }'
    x-on:keydown.escape.window="if (open) closeDrawer()"
    x-on:open-drawer.window="if ($event.detail?.id === @js($id)) openDrawer()"
    x-on:close-drawer.window="if ($event.detail?.id === @js($id)) closeDrawer()"
    {{ $attributes->only('class') }}
>
    @isset($trigger)
        <div data-slot="drawer-trigger" x-on:click="openDrawer()" class="inline-block">{{ $trigger }}</div>
    @endisset

    <div
        data-slot="drawer-overlay"
        x-show="open"
        x-cloak
        x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        x-on:click.self="closeDrawer()"
        x-bind:aria-hidden="!open"
        style="display: none"
        class="fixed inset-0 z-50 bg-black/50 motion-reduce:transition-none"
    >
        <section
            x-ref="panel"
            x-show="open"
            x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full"
            x-on:keydown="trapFocus($event)"
            role="dialog"
            aria-modal="true"
            @if($title) aria-labelledby="{{ $titleId }}" @else aria-label="{{ __('ui-kit::ui.ui_drawer') }}" @endif
            @if($description) aria-describedby="{{ $descriptionId }}" @endif
            data-slot="drawer-content"
            class="fixed inset-x-0 bottom-0 z-50 flex max-h-[80vh] flex-col rounded-t-lg border-t bg-background"
        >
            <div aria-hidden="true" class="mx-auto mt-4 h-2 w-[100px] shrink-0 rounded-full bg-muted"></div>
            <div class="mx-auto flex min-h-0 w-full max-w-sm flex-1 flex-col">
                @if($title || $description)
                    <header data-slot="drawer-header" class="flex flex-col gap-1.5 p-4 text-center">
                        @if($title)<h2 id="{{ $titleId }}" data-slot="drawer-title" class="font-semibold text-foreground">{{ $title }}</h2>@endif
                        @if($description)<p id="{{ $descriptionId }}" data-slot="drawer-description" class="text-sm text-muted-foreground">{{ $description }}</p>@endif
                    </header>
                @endif
                <div class="min-h-0 flex-1 overflow-y-auto px-4 text-sm">{{ $slot }}</div>
                @isset($footer)
                    <footer data-slot="drawer-footer" class="mt-auto flex flex-col gap-2 p-4">{{ $footer }}</footer>
                @endisset
            </div>
        </section>
    </div>
</div>
