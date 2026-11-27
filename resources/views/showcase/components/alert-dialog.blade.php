<section id="alert-dialog" data-ui-component="alert-dialog" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_alert_dialog') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.alert-dialog id="showcase-alert-dialog">
        <x-slot:trigger><x-ui.button variant="danger">{{ __('ui-kit::showcase.ui_open_alert_dialog') }}</x-ui.button></x-slot:trigger>
        <x-slot:title>{{ __('ui-kit::showcase.ui_alert_dialog_title') }}</x-slot:title>
        <x-slot:description>{{ __('ui-kit::showcase.ui_alert_dialog_body') }}</x-slot:description>
        <x-slot:footer>
            <x-ui.button variant="outline" data-alert-cancel x-on:click="closeAlertDialog()">{{ __('ui-kit::showcase.cancel') }}</x-ui.button>
            <x-ui.button variant="danger" x-on:click="closeAlertDialog()">{{ __('ui-kit::showcase.delete') }}</x-ui.button>
        </x-slot:footer>
    </x-ui.alert-dialog>
</div>
</section>
