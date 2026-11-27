<section id="select" data-ui-component="select" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_select') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.select name="showcase_plan" :label="__('ui-kit::showcase.plan')" :placeholder="__('ui-kit::showcase.ui_choose')">
        <option value="free">{{ __('ui-kit::showcase.ui_option_free') }}</option>
        <option value="pro">{{ __('ui-kit::showcase.ui_option_pro') }}</option>
    </x-ui.select>
    <x-ui.select name="showcase_role" :label="__('ui-kit::showcase.role')" :error="__('ui-kit::showcase.ui_required')" :required="true">
        <option value="">{{ __('ui-kit::showcase.ui_choose') }}</option>
        <option value="admin">{{ __('ui-kit::showcase.ui_option_admin') }}</option>
    </x-ui.select>
    <x-ui.select name="showcase_month" :label="__('ui-kit::showcase.ui_month')" :placeholder="__('ui-kit::showcase.ui_choose')" :hint="__('ui-kit::showcase.ui_select_typeahead_hint')">
        @foreach(range(1, 12) as $month)
            <option value="{{ $month }}" @disabled($month === 2)>{{ \Illuminate\Support\Carbon::create(2026, $month, 1)->locale(app()->getLocale())->translatedFormat('F') }}</option>
        @endforeach
    </x-ui.select>
    <x-ui.select name="showcase_disabled_select" :label="__('ui-kit::showcase.ui_disabled')" disabled>
        <option value="free">{{ __('ui-kit::showcase.ui_option_free') }}</option>
    </x-ui.select>
</div>
</section>
