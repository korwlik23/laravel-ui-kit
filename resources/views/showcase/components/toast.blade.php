<section id="toast" data-ui-component="toast" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_toast') }}</h2>
<div class="{{ $panelClass }} grid gap-4 md:grid-cols-2">
    <x-ui.toast variant="success" :title="__('ui-kit::showcase.ui_alert_saved')">{{ __('ui-kit::showcase.ui_alert_body') }}</x-ui.toast>
    <x-ui.toast variant="danger" :title="__('ui-kit::showcase.error')">{{ __('ui-kit::showcase.ui_alert_error') }}</x-ui.toast>
</div>
</section>
