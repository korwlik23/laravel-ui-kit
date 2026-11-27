<section id="dialog" data-ui-component="dialog" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_modal') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.dialog id="showcase-dialog" :title="__('ui-kit::showcase.ui_dialog_title')" :description="__('ui-kit::showcase.ui_dialog_body')">
        <x-slot:trigger><x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_open_dialog') }}</x-ui.button></x-slot:trigger>
        <div class="grid gap-4">
            <x-ui.input name="showcase_dialog_name" :label="__('ui-kit::showcase.name')" value="{{ __('ui-kit::showcase.ui_sample_user') }}" />
            <x-ui.input name="showcase_dialog_email" :label="__('ui-kit::showcase.email')" value="sample@example.com" />
        </div>
        <x-slot:footer>
            <x-ui.button variant="outline" x-on:click="closeDialog()">{{ __('ui-kit::showcase.cancel') }}</x-ui.button>
            <x-ui.button x-on:click="closeDialog()">{{ __('ui-kit::showcase.save') }}</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>
</div>
</section>
