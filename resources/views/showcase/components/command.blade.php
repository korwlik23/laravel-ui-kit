<section id="command" data-ui-component="command" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_command') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.command class="max-w-md rounded-md border">
        <x-ui.command-input />
        <x-ui.command-list>
            <x-ui.command-empty />
            <x-ui.command-group :heading="__('ui-kit::showcase.ui_command_suggestions')">
                <x-ui.command-item value="calendar">{{ __('ui-kit::showcase.ui_calendar') }}</x-ui.command-item>
                <x-ui.command-item value="users">{{ __('ui-kit::showcase.ui_command_users') }}</x-ui.command-item>
                <x-ui.command-item value="billing">{{ __('ui-kit::showcase.ui_command_billing') }}</x-ui.command-item>
            </x-ui.command-group>
            <x-ui.command-separator />
            <x-ui.command-group :heading="__('ui-kit::showcase.ui_command_actions')">
                <x-ui.command-item value="profile">{{ __('ui-kit::showcase.profile') }}<x-ui.command-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'P']) }}</x-ui.command-shortcut></x-ui.command-item>
                <x-ui.command-item value="settings">{{ __('ui-kit::showcase.settings') }}<x-ui.command-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'S']) }}</x-ui.command-shortcut></x-ui.command-item>
            </x-ui.command-group>
        </x-ui.command-list>
    </x-ui.command>

    <x-ui.command-dialog id="showcase-command">
        <x-ui.command-input />
        <x-ui.command-list>
            <x-ui.command-empty />
            <x-ui.command-group :heading="__('ui-kit::showcase.ui_command_suggestions')">
                <x-ui.command-item value="calendar">{{ __('ui-kit::showcase.ui_calendar') }}</x-ui.command-item>
                <x-ui.command-item value="users">{{ __('ui-kit::showcase.ui_command_users') }}</x-ui.command-item>
            </x-ui.command-group>
        </x-ui.command-list>
    </x-ui.command-dialog>
    <x-ui.button variant="outline" x-on:click="window.dispatchEvent(new CustomEvent('open-command'))">
        {{ __('ui-kit::showcase.ui_command_open') }} <x-ui.command-shortcut>{{ __('ui-kit::showcase.ui_shortcut_ctrl', ['key' => 'K']) }}</x-ui.command-shortcut>
    </x-ui.button>
</div>
</section>
