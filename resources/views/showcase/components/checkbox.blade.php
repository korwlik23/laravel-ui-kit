<section id="checkbox" data-ui-component="checkbox" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_checkbox') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.checkbox name="showcase_terms" value="accepted" :label="__('ui-kit::showcase.ui_terms')" :description="__('ui-kit::showcase.ui_terms_hint')" :checked="true" />
    <x-ui.checkbox name="showcase_updates" :label="__('ui-kit::showcase.ui_updates')" :error="__('ui-kit::showcase.ui_required')" />
    <x-ui.checkbox name="showcase_disabled" :label="__('ui-kit::showcase.ui_disabled')" :disabled="true" />
</div>
</section>
