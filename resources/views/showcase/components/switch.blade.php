<section id="switch" data-ui-component="switch" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_switch') }}</h2>
<div class="{{ $panelClass }} max-w-xl space-y-5">
    <x-ui.switch name="showcase_notifications" :label="__('ui-kit::showcase.ui_notifications_enabled')" :description="__('ui-kit::showcase.ui_notifications_hint')" :checked="true" />
    <x-ui.switch name="showcase_disabled_switch" :label="__('ui-kit::showcase.ui_disabled')" :disabled="true" />
</div>
</section>
