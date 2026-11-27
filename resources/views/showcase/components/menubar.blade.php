<section id="menubar" data-ui-component="menubar" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_menubar') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.menubar>
        <x-ui.menubar-menu>
            <x-ui.menubar-trigger name="file">{{ __('ui-kit::showcase.ui_menu_file') }}</x-ui.menubar-trigger>
            <x-ui.menubar-content name="file">
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_new_tab') }}<x-ui.menubar-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'T']) }}</x-ui.menubar-shortcut></x-ui.menubar-item>
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_new_window') }}<x-ui.menubar-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'N']) }}</x-ui.menubar-shortcut></x-ui.menubar-item>
                <x-ui.menubar-separator />
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_print') }}<x-ui.menubar-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'P']) }}</x-ui.menubar-shortcut></x-ui.menubar-item>
            </x-ui.menubar-content>
        </x-ui.menubar-menu>
        <x-ui.menubar-menu>
            <x-ui.menubar-trigger name="edit">{{ __('ui-kit::showcase.edit') }}</x-ui.menubar-trigger>
            <x-ui.menubar-content name="edit">
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_undo') }}<x-ui.menubar-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'Z']) }}</x-ui.menubar-shortcut></x-ui.menubar-item>
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_redo') }}<x-ui.menubar-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'Y']) }}</x-ui.menubar-shortcut></x-ui.menubar-item>
            </x-ui.menubar-content>
        </x-ui.menubar-menu>
        <x-ui.menubar-menu>
            <x-ui.menubar-trigger name="view">{{ __('ui-kit::showcase.ui_menu_view') }}</x-ui.menubar-trigger>
            <x-ui.menubar-content name="view">
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_zoom_in') }}</x-ui.menubar-item>
                <x-ui.menubar-item>{{ __('ui-kit::showcase.ui_menu_reset_zoom') }}</x-ui.menubar-item>
            </x-ui.menubar-content>
        </x-ui.menubar-menu>
    </x-ui.menubar>
</div>
</section>
