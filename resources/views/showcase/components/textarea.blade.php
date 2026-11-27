<section id="textarea" data-ui-component="textarea" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_textarea') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.textarea name="showcase_description" :label="__('ui-kit::showcase.description')" :hint="__('ui-kit::showcase.ui_hint')" rows="4" />
    <x-ui.textarea name="showcase_error" :label="__('ui-kit::showcase.description')" :error="__('ui-kit::showcase.ui_required')" rows="4" />
    <x-ui.textarea name="showcase_disabled_textarea" :label="__('ui-kit::showcase.ui_disabled')" disabled rows="4" />
</div>
</section>
