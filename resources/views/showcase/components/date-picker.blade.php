<section id="date-picker" data-ui-component="date-picker" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_date_picker') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.date-picker name="showcase_start_date" :label="__('ui-kit::showcase.ui_start_date')" :hint="__('ui-kit::showcase.ui_date_picker_hint')" value="2026-08-07" />
    <x-ui.date-picker name="showcase_end_date" :label="__('ui-kit::showcase.ui_end_date')" :error="__('ui-kit::showcase.ui_invalid_date')" />
    <x-ui.date-picker name="showcase_disabled_date" :label="__('ui-kit::showcase.ui_disabled')" disabled />
</div>
</section>
