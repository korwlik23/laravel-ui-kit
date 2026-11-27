{{--
    shadcn Select: custom popover listbox. Children are plain <option> elements (same API as a native select).
    A visually hidden native <select> keeps name / required / old() / form submit / change events working.
    An <option value=""> is treated as the placeholder and is not listed. Use x-ui.native-select for the OS picker.
--}}
@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'placeholder' => null,
])

@php
    $name = (string) $attributes->get('name', '');
    $selectId = $id ?: ($name ? 'select-' . $name : uniqid('select-'));
    $listId = $selectId . '-listbox';
    $hasError = filled($error) || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?: (isset($errors) ? $errors->first($name) : '');
    $hintId = $selectId . '-hint';
    $errorId = $selectId . '-error';
    $describedBy = $hasError ? $errorId : ($hint ? $hintId : null);
    $isDisabled = $disabled || $attributes->has('disabled');
@endphp

@once
<script>
    window.uiSelect = function (listId) {
        return {
            open: false, value: '', placeholder: '', options: [], active: -1, typed: '', typedAt: 0,
            init() {
                const native = this.$refs.native;
                const empty = Array.from(native.options).find((o) => o.value === '');
                this.placeholder = empty ? empty.text : '';
                this.options = Array.from(native.options).filter((o) => o.value !== '')
                    .map((o) => ({ value: o.value, label: o.text, disabled: o.disabled }));
                this.value = native.value;
            },
            current() { return this.options.find((o) => o.value === this.value); },
            optionId(i) { return listId + '-' + i; },
            enabled() { return this.options.map((o, i) => (o.disabled ? -1 : i)).filter((i) => i >= 0); },
            show() {
                if (this.$refs.trigger.disabled) return;
                const selected = this.options.findIndex((o) => o.value === this.value);
                this.active = selected >= 0 ? selected : (this.enabled()[0] ?? -1);
                this.open = true;
                this.$nextTick(() => document.getElementById(this.optionId(this.active))?.scrollIntoView({ block: 'nearest' }));
            },
            hide() { this.open = false; },
            move(delta) {
                const list = this.enabled(); if (!list.length) return;
                const pos = list.indexOf(this.active);
                this.active = list[Math.min(Math.max(pos + delta, 0), list.length - 1)] ?? list[0];
                document.getElementById(this.optionId(this.active))?.scrollIntoView({ block: 'nearest' });
            },
            choose(i) {
                const option = this.options[i]; if (!option || option.disabled) return;
                this.value = option.value;
                this.$refs.native.value = option.value;
                this.$refs.native.dispatchEvent(new Event('input', { bubbles: true }));
                this.$refs.native.dispatchEvent(new Event('change', { bubbles: true }));
                this.hide();
                this.$refs.trigger.focus();
            },
            typeahead(key) {
                const now = Date.now();
                this.typed = (now - this.typedAt > 600 ? '' : this.typed) + key.toLowerCase();
                this.typedAt = now;
                const match = this.options.findIndex((o) => !o.disabled && o.label.toLowerCase().startsWith(this.typed));
                if (match < 0) return;
                if (this.open) { this.active = match; } else { this.choose(match); }
            },
            onKey(event) {
                const k = event.key;
                if (!this.open) {
                    if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(k)) { event.preventDefault(); this.show(); }
                    else if (k.length === 1 && !event.ctrlKey && !event.metaKey) { this.typeahead(k); }
                    return;
                }
                if (k === 'ArrowDown') { event.preventDefault(); this.move(1); }
                else if (k === 'ArrowUp') { event.preventDefault(); this.move(-1); }
                else if (k === 'Home') { event.preventDefault(); this.move(-Infinity); }
                else if (k === 'End') { event.preventDefault(); this.move(Infinity); }
                else if (k === 'Enter' || k === ' ') { event.preventDefault(); this.choose(this.active); }
                else if (k === 'Escape') { event.preventDefault(); event.stopPropagation(); this.hide(); }
                else if (k === 'Tab') { this.hide(); }
                else if (k.length === 1 && !event.ctrlKey && !event.metaKey) { this.typeahead(k); }
            },
        };
    };
</script>
@endonce

<div data-slot="select" x-data="uiSelect(@js($listId))" x-on:click.outside="hide()" {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $selectId }}" class="block text-sm font-medium leading-none">
            {{ $label }} @if($required)<span class="ml-0.5 text-destructive" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <div class="relative">
        <select x-ref="native" tabindex="-1" aria-hidden="true"
                x-on:change="value = $event.target.value"
                @if($required) required @endif
                @if($isDisabled) disabled @endif
                {{ $attributes->except(['class', 'id', 'disabled'])->merge(['class' => 'sr-only']) }}>
            @if($placeholder)<option value="">{{ $placeholder }}</option>@endif
            {{ $slot }}
        </select>
        <button type="button" id="{{ $selectId }}" x-ref="trigger" data-slot="select-trigger"
                role="combobox" aria-haspopup="listbox" aria-controls="{{ $listId }}"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                x-bind:aria-activedescendant="open && active >= 0 ? optionId(active) : null"
                x-on:click="open ? hide() : show()"
                x-on:keydown="onKey($event)"
                @if($isDisabled) disabled @endif
                @if($hasError) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                class="flex h-9 w-full min-w-0 items-center justify-between gap-2 rounded-md border border-input bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:bg-input/30 dark:hover:bg-input/50 dark:aria-invalid:ring-destructive/40">
            <span data-slot="select-value" class="truncate" x-bind:class="current() ? '' : 'text-muted-foreground'" x-text="current() ? current().label : placeholder">{{ $placeholder }}</span>
            <svg class="size-4 shrink-0 opacity-50" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
        </button>
        <div id="{{ $listId }}" role="listbox" data-slot="select-content"
             @if($label) aria-label="{{ $label }}" @endif
             x-show="open"
             x-transition:enter="transition duration-100 ease-out motion-reduce:transition-none"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition duration-75 ease-in motion-reduce:transition-none"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none"
             class="absolute inset-x-0 top-full z-50 mt-1 max-h-60 origin-top overflow-y-auto rounded-md border bg-popover p-1 text-popover-foreground shadow-md">
            <template x-for="(option, index) in options" :key="index">
                <div role="option" data-slot="select-item"
                     x-bind:id="optionId(index)"
                     x-bind:aria-selected="option.value === value ? 'true' : 'false'"
                     x-bind:aria-disabled="option.disabled ? 'true' : null"
                     x-on:click="choose(index)"
                     x-on:mousemove="if (!option.disabled) active = index"
                     x-bind:class="{ 'bg-accent text-accent-foreground': active === index, 'pointer-events-none opacity-50': option.disabled }"
                     class="relative flex w-full cursor-default items-center gap-2 rounded-sm py-1.5 pr-8 pl-2 text-sm outline-none select-none">
                    <span class="truncate" x-text="option.label"></span>
                    <span x-show="option.value === value" class="absolute right-2 flex size-3.5 items-center justify-center">
                        <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" /></svg>
                    </span>
                </div>
            </template>
        </div>
    </div>
    @if($hint && !$hasError)<p id="{{ $hintId }}" class="text-sm text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)<p id="{{ $errorId }}" class="text-sm text-destructive" role="alert">{{ $errorMessage }}</p>@endif
</div>
