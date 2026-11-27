<section id="context-menu" data-ui-component="context-menu" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_context_menu') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.context-menu class="max-w-md">
        <x-slot:trigger>{{ __('ui-kit::showcase.ui_context_menu_hint', ['shortcut' => 'Shift+F10']) }}</x-slot:trigger>
        <x-ui.context-menu-label>{{ __('ui-kit::showcase.ui_command_actions') }}</x-ui.context-menu-label>
        <x-ui.context-menu-separator />
        <x-ui.context-menu-item>{{ __('ui-kit::showcase.ui_menu_back') }}</x-ui.context-menu-item>
        <x-ui.context-menu-item :disabled="true">{{ __('ui-kit::showcase.ui_menu_forward') }}</x-ui.context-menu-item>
        <x-ui.context-menu-item>{{ __('ui-kit::showcase.ui_menu_reload') }}</x-ui.context-menu-item>
        <x-ui.context-menu-separator />
        <x-ui.context-menu-item>{{ __('ui-kit::showcase.ui_menu_save_as') }}</x-ui.context-menu-item>
        <x-ui.context-menu-item>{{ __('ui-kit::showcase.ui_menu_view_source') }}</x-ui.context-menu-item>
        <x-ui.context-menu-separator />
        <x-ui.context-menu-item variant="danger">{{ __('ui-kit::showcase.delete') }}</x-ui.context-menu-item>
    </x-ui.context-menu>
</div>
</section>
