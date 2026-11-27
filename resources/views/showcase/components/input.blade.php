<section id="input" data-ui-component="input" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_input') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.input name="showcase_name" :label="__('ui-kit::showcase.name')" :hint="__('ui-kit::showcase.ui_hint')" :required="true" />
    <x-ui.input name="showcase_email" type="email" :label="__('ui-kit::showcase.email')" :error="__('ui-kit::showcase.ui_required')" />
    <x-ui.input name="showcase_amount" type="number" prefix="฿" :label="__('ui-kit::showcase.ui_mrr')" />
    <x-ui.input name="showcase_domain" suffix=".com" :label="__('ui-kit::showcase.ui_sample_company')" :disabled="true" />
    <x-ui.input name="showcase_readonly" :label="__('ui-kit::showcase.ui_readonly')" value="{{ __('ui-kit::showcase.ui_sample_company') }}" readonly />
</div>
</section>
