<section id="alert" data-ui-component="alert" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_alert') }}</h2>
<div class="space-y-3">
    <x-ui.alert variant="info">{{ __('ui-kit::showcase.ui_info_message') }}</x-ui.alert>
    <x-ui.alert variant="success" :title="__('ui-kit::showcase.ui_alert_saved')">{{ __('ui-kit::showcase.ui_alert_body') }}</x-ui.alert>
    <x-ui.alert variant="warning" :dismissible="true">{{ __('ui-kit::showcase.ui_alert_warning') }}</x-ui.alert>
    <x-ui.alert variant="danger" :title="__('ui-kit::showcase.error')">{{ __('ui-kit::showcase.ui_alert_error') }}</x-ui.alert>
</div>
</section>
