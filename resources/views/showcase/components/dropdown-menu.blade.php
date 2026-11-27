<section id="dropdown-menu" data-ui-component="dropdown-menu" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_dropdown') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap gap-4">
    <x-ui.dropdown-menu width="md">
        <x-slot:trigger>{{ __('ui-kit::showcase.actions') }}</x-slot:trigger>
        <x-ui.dropdown-menu-label>{{ __('ui-kit::showcase.ui_sample_user') }}</x-ui.dropdown-menu-label>
        <x-ui.dropdown-menu-separator />
        <x-ui.dropdown-menu-item shortcut="Ctrl+P">{{ __('ui-kit::showcase.profile') }}</x-ui.dropdown-menu-item>
        <x-ui.dropdown-menu-item shortcut="Ctrl+S">{{ __('ui-kit::showcase.settings') }}</x-ui.dropdown-menu-item>
        <x-ui.dropdown-menu-item :disabled="true">{{ __('ui-kit::showcase.ui_disabled') }}</x-ui.dropdown-menu-item>
        <x-ui.dropdown-menu-separator />
        <x-ui.dropdown-menu-item variant="destructive">{{ __('ui-kit::showcase.delete') }}</x-ui.dropdown-menu-item>
    </x-ui.dropdown-menu>
    <x-ui.dropdown-menu variant="icon" align="end" :label="__('ui-kit::showcase.actions')">
        <x-slot:trigger><svg aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="2" /><circle cx="12" cy="12" r="2" /><circle cx="19" cy="12" r="2" /></svg></x-slot:trigger>
        <x-ui.dropdown-menu-item>{{ __('ui-kit::showcase.edit') }}</x-ui.dropdown-menu-item>
        <x-ui.dropdown-menu-item variant="destructive">{{ __('ui-kit::showcase.delete') }}</x-ui.dropdown-menu-item>
    </x-ui.dropdown-menu>
</div>
</section>
