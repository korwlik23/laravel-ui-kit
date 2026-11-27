<div data-slot="command-empty" data-command-empty hidden {{ $attributes->merge(['class' => 'py-6 text-center text-sm']) }}>
    {{ $slot->isEmpty() ? __('ui-kit::ui.ui_command_empty') : $slot }}
</div>
