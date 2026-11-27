@props(['placeholder' => null])

@php
    $label = $placeholder ?? __('ui-kit::ui.ui_command_placeholder');
@endphp

<div data-slot="command-input-wrapper" class="flex h-9 items-center gap-2 border-b px-3">
    <svg class="size-4 shrink-0 opacity-50" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="2" /><path stroke-linecap="round" stroke-width="2" d="M20 20l-3.5-3.5" /></svg>
    <input type="text" role="combobox" aria-expanded="true" aria-autocomplete="list" autocomplete="off" spellcheck="false"
           placeholder="{{ $label }}" aria-label="{{ $label }}"
           x-on:input="filter($event.target.value)"
           {{ $attributes->merge(['class' => 'flex h-10 w-full bg-transparent py-3 text-sm outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50']) }}>
</div>
