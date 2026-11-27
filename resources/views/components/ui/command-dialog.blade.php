@props([
    'id' => 'command-dialog',
    'shortcut' => 'k',
    'title' => null,
])

@php
    $shortcutKey = $shortcut ? strtolower((string) $shortcut) : null;
@endphp

<div data-slot="command-dialog"
     x-data="{
         open() {
             this.$dispatch('open-dialog', { id: @js($id) });
             setTimeout(() => this.$root.querySelector('input[role=combobox]')?.focus(), 0);
         }
     }"
     x-on:open-command.window="open()"
     @if($shortcutKey) x-on:keydown.window="if (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === @js($shortcutKey)) { $event.preventDefault(); open() }" @endif
     x-on:command-select="$dispatch('close-dialog', { id: @js($id) })"
     {{ $attributes->merge(['class' => 'contents']) }}>
    <x-ui.dialog :id="$id" :title="$title ?? __('ui-kit::ui.ui_command_palette')" size="lg">
        <x-ui.command class="-m-6 rounded-none">
            {{ $slot }}
        </x-ui.command>
    </x-ui.dialog>
</div>
