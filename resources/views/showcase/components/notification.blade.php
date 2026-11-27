<section id="notification" data-ui-component="notification" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_notification') }}</h2>
<div class="{{ $panelClass }} space-y-3">
    <x-ui.notification :title="__('ui-kit::showcase.ui_alert_saved')" :message="__('ui-kit::showcase.ui_alert_body')" :time="__('ui-kit::showcase.ui_just_now')" :unread="true" :dismissible="true" />
    <x-ui.notification :title="__('ui-kit::showcase.ui_alert_warning')" :message="__('ui-kit::showcase.ui_alert_error')" :time="__('ui-kit::showcase.ui_just_now')" href="#notification" />
</div>
</section>
