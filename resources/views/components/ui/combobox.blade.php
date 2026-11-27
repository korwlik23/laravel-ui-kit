@props([
    'name' => null,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'searchPlaceholder' => null,
    'id' => null,
    'disabled' => false,
])

@php
    $cid = $id ?: uniqid('combobox-');
    $listId = $cid . '-list';
    $current = $value === null ? '' : (string) $value;
    $selectedLabel = array_key_exists($current, $options) ? (string) $options[$current] : null;
    $placeholderText = $placeholder ?? __('ui-kit::ui.ui_choose');
    $searchText = $searchPlaceholder ?? __('ui-kit::ui.ui_combobox_search');
@endphp

@once
<script>
    window.uiCombobox = function (config) {
        return {
            open: false,
            value: config.value,
            label: config.label,
            hasValue: config.value !== '',
            active: 0,
            options() { return Array.from(this.$root.querySelectorAll('[role="option"]')); },
            visible() { return this.options().filter((el) => !el.hidden); },
            trigger() { return this.$root.querySelector('[role="combobox"]'); },
            toggle() { this.open ? this.close() : this.show(); },
            show() {
                this.open = true;
                this.$refs.search.value = '';
                this.filter('');
                this.active = Math.max(0, this.visible().findIndex((el) => el.dataset.value === this.value));
                this.mark();
                this.$nextTick(() => this.$refs.search.focus());
            },
            close() { this.open = false; },
            choose(el) {
                this.value = el.dataset.value;
                this.label = el.dataset.label;
                this.hasValue = true;
                this.close();
                this.trigger().focus();
            },
            filter(text) {
                const query = text.trim().toLowerCase();
                this.options().forEach((el) => {
                    el.hidden = query !== '' && !el.dataset.label.toLowerCase().includes(query);
                });
                this.$refs.empty.hidden = this.visible().length > 0;
                this.active = 0;
                this.mark();
            },
            hover(el) {
                const index = this.visible().indexOf(el);
                if (index >= 0) {
                    this.active = index;
                    this.mark();
                }
            },
            move(step) {
                const count = this.visible().length;
                if (count) {
                    this.active = (this.active + step + count) % count;
                    this.mark();
                }
            },
            mark() {
                const current = this.visible()[this.active];
                this.options().forEach((el) => { el.dataset.active = 'false'; });
                if (current) {
                    current.dataset.active = 'true';
                    current.scrollIntoView({ block: 'nearest' });
                    this.$refs.search.setAttribute('aria-activedescendant', current.id);
                } else {
                    this.$refs.search.removeAttribute('aria-activedescendant');
                }
            },
            keydown(event) {
                if (event.key === 'Escape' && this.open) {
                    event.preventDefault();
                    this.close();
                    this.trigger().focus();
                } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    if (!this.open) {
                        this.show();
                    } else {
                        this.move(event.key === 'ArrowDown' ? 1 : -1);
                    }
                } else if (event.key === 'Enter' && this.open) {
                    event.preventDefault();
                    const current = this.visible()[this.active];
                    if (current) {
                        this.choose(current);
                    }
                }
            },
        };
    };
</script>
@endonce

<div data-slot="combobox"
     x-data="uiCombobox({ value: @js($current), label: @js($selectedLabel ?? $placeholderText) })"
     x-on:keydown="keydown($event)"
     x-on:click.outside="close()"
     {{ $attributes->merge(['class' => 'relative inline-block w-64']) }}>
    <button type="button" role="combobox" id="{{ $cid }}"
            aria-haspopup="listbox" aria-controls="{{ $listId }}"
            x-bind:aria-expanded="open"
            x-on:click="toggle()"
            @disabled($disabled)
            class="flex h-9 w-full items-center justify-between gap-2 rounded-md border border-input bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50">
        <span x-text="label" x-bind:class="hasValue ? '' : 'text-muted-foreground'" class="truncate">{{ $selectedLabel ?? $placeholderText }}</span>
        <svg class="size-4 shrink-0 opacity-50" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4M8 15l4 4 4-4" /></svg>
    </button>

    <div x-show="open" x-cloak style="display: none" x-transition.opacity.duration.100ms
         class="absolute left-0 top-full z-50 mt-1 w-full overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md">
        <div class="flex h-9 items-center gap-2 border-b px-3">
            <svg class="size-4 shrink-0 opacity-50" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="2" /><path stroke-linecap="round" stroke-width="2" d="M20 20l-3.5-3.5" /></svg>
            <input x-ref="search" type="text" autocomplete="off" spellcheck="false" role="searchbox"
                   aria-controls="{{ $listId }}" aria-label="{{ $searchText }}" placeholder="{{ $searchText }}"
                   x-on:input="filter($event.target.value)"
                   class="h-9 w-full bg-transparent text-sm outline-none placeholder:text-muted-foreground">
        </div>
        <ul id="{{ $listId }}" role="listbox" aria-label="{{ __('ui-kit::ui.ui_combobox_options') }}" class="max-h-64 overflow-y-auto p-1">
            @foreach($options as $optionValue => $optionLabel)
                <li id="{{ $cid }}-option-{{ $loop->index }}" role="option"
                    data-value="{{ $optionValue }}" data-label="{{ $optionLabel }}" data-active="false"
                    x-bind:aria-selected="value === $el.dataset.value"
                    x-on:click="choose($el)" x-on:mousemove="hover($el)"
                    class="relative flex cursor-default items-center rounded-sm py-1.5 pr-8 pl-2 text-sm outline-none select-none data-[active=true]:bg-accent data-[active=true]:text-accent-foreground">
                    <span class="truncate">{{ $optionLabel }}</span>
                    <svg x-show="value === $el.parentElement.dataset.value" class="absolute right-2 size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </li>
            @endforeach
        </ul>
        <p x-ref="empty" hidden class="py-6 text-center text-sm text-muted-foreground">{{ __('ui-kit::ui.ui_combobox_empty') }}</p>
    </div>

    @if($name)
        <input type="hidden" name="{{ $name }}" x-bind:value="value">
    @endif
</div>
