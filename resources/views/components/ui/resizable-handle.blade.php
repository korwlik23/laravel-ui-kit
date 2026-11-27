@props([
    'withHandle' => false,
])

<div data-slot="resizable-handle" role="separator" tabindex="0"
    aria-label="{{ __('ui-kit::ui.ui_resize_handle') }}"
    x-bind:aria-orientation="orientation === 'horizontal' ? 'vertical' : 'horizontal'"
    x-bind:aria-valuenow="valueOf($el)"
    x-bind:class="orientation === 'horizontal' ? 'w-px cursor-col-resize after:absolute after:inset-y-0 after:-left-1.5 after:-right-1.5' : 'h-px w-full cursor-row-resize after:absolute after:inset-x-0 after:-top-1.5 after:-bottom-1.5'"
    x-on:pointerdown="startDrag($event, $el)"
    x-on:keydown="onKey($event, $el)"
    {{ $attributes->merge(['class' => 'relative flex shrink-0 touch-none select-none items-center justify-center bg-border outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50']) }}>
    @if($withHandle)
        <div class="z-10 flex h-4 w-3 items-center justify-center rounded-xs border bg-border" x-bind:class="orientation === 'vertical' ? 'rotate-90' : ''" aria-hidden="true">
            <svg class="size-2.5 text-muted-foreground" fill="currentColor" viewBox="0 0 10 10">
                <circle cx="3" cy="2" r="1" /><circle cx="7" cy="2" r="1" />
                <circle cx="3" cy="5" r="1" /><circle cx="7" cy="5" r="1" />
                <circle cx="3" cy="8" r="1" /><circle cx="7" cy="8" r="1" />
            </svg>
        </div>
    @endif
</div>
