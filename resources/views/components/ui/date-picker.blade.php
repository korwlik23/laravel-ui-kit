{{--
    shadcn DatePicker: an outline button that opens x-ui.calendar in a popover.
    Submits Y-m-d under `name` (and works with required / old() / $errors like x-ui.input).
--}}
@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'min' => null,
    'max' => null,
    'id' => null,
    'placeholder' => null,
])

@php
    $name = (string) $attributes->get('name', '');
    $value = (string) ($attributes->get('value') ?? ($name !== '' ? old($name, '') : ''));
    $dateId = $id ?: ($name ? 'date-' . $name : uniqid('date-'));
    $popoverId = $dateId . '-popover';
    $hasError = filled($error) || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?: (isset($errors) ? $errors->first($name) : '');
    $hintId = $dateId . '-hint';
    $errorId = $dateId . '-error';
    $describedBy = $hasError ? $errorId : ($hint ? $hintId : null);
    $isDisabled = $disabled || $attributes->has('disabled');
    $placeholderText = $placeholder ?? __('ui-kit::ui.ui_pick_date');
@endphp

<div data-slot="date-picker"
     x-data="{
         open: false,
         value: @js($value),
         display() {
             if (!this.value) return '';
             const [y, m, d] = this.value.split('-').map(Number);
             return new Intl.DateTimeFormat(document.documentElement.lang || undefined, { dateStyle: 'long' }).format(new Date(y, m - 1, d));
         },
         close(focus = true) { if (!this.open) return; this.open = false; if (focus) this.$refs.trigger.focus(); },
     }"
     x-on:click.outside="close(false)"
     x-on:keydown.escape="if (open) { $event.stopPropagation(); close(); }"
     {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $dateId }}" class="block text-sm font-medium leading-none">{{ $label }}@if($required) <span class="text-destructive" aria-hidden="true">*</span>@endif</label>
    @endif
    <div class="relative">
        <button type="button" id="{{ $dateId }}" x-ref="trigger" data-slot="date-picker-trigger"
                x-on:click="open = !open"
                aria-haspopup="dialog" aria-controls="{{ $popoverId }}"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                @if($isDisabled) disabled @endif
                @if($hasError) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                class="flex h-9 w-full min-w-0 items-center gap-2 rounded-md border border-input bg-transparent px-3 py-2 text-left text-sm font-normal shadow-xs outline-none transition-[color,box-shadow] hover:bg-accent hover:text-accent-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:hover:bg-input/50 dark:aria-invalid:ring-destructive/40">
            <svg class="size-4 shrink-0 opacity-60" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" /><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" /></svg>
            <span class="truncate" x-bind:class="value ? '' : 'text-muted-foreground'" x-text="value ? display() : @js($placeholderText)">{{ $value !== '' ? $value : $placeholderText }}</span>
        </button>
        {{-- Visually hidden real input so `required` blocks submit and the value posts under `name`. --}}
        <input type="text" tabindex="-1" aria-hidden="true" class="sr-only" x-bind:value="value"
               value="{{ $value }}"
               @if($required) required @endif
               @if($isDisabled) disabled @endif
               {{ $attributes->except(['class', 'id', 'value', 'disabled']) }}>
        <div id="{{ $popoverId }}" role="dialog" aria-label="{{ $label ?? __('ui-kit::ui.ui_date_picker') }}" data-slot="date-picker-content"
             x-show="open"
             x-transition:enter="transition duration-100 ease-out motion-reduce:transition-none"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition duration-75 ease-in motion-reduce:transition-none"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-on:calendar-select.stop="value = $event.detail.value; close()"
             style="display: none"
             class="absolute left-0 top-full z-50 mt-1 w-auto origin-top-left rounded-md border bg-popover text-popover-foreground shadow-md">
            <x-ui.calendar :value="$value ?: null" :min="$min" :max="$max" :framed="false" />
        </div>
    </div>
    @if($hint && !$hasError)<p id="{{ $hintId }}" class="text-sm text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)<p id="{{ $errorId }}" class="text-sm text-destructive" role="alert">{{ $errorMessage }}</p>@endif
</div>
