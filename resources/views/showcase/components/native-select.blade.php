<section id="native-select" data-ui-component="native-select" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_native_select') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.native-select name="showcase_native_plan" :label="__('ui-kit::showcase.plan')" :placeholder="__('ui-kit::showcase.ui_choose')">
        <option value="free">{{ __('ui-kit::showcase.ui_option_free') }}</option>
        <option value="pro">{{ __('ui-kit::showcase.ui_option_pro') }}</option>
    </x-ui.native-select>
    <x-ui.native-select name="showcase_native_error" :label="__('ui-kit::showcase.role')" :error="__('ui-kit::showcase.ui_required')" :required="true">
        <option value="">{{ __('ui-kit::showcase.ui_choose') }}</option>
        <option value="admin">{{ __('ui-kit::showcase.ui_option_admin') }}</option>
    </x-ui.native-select>
    <x-ui.native-select name="showcase_native_sm" size="sm" :label="__('ui-kit::showcase.ui_size_sm')">
        <option value="free">{{ __('ui-kit::showcase.ui_option_free') }}</option>
    </x-ui.native-select>
    <x-ui.native-select name="showcase_native_lg" size="lg" :label="__('ui-kit::showcase.ui_size_lg')">
        <option value="pro">{{ __('ui-kit::showcase.ui_option_pro') }}</option>
    </x-ui.native-select>
    <x-ui.native-select name="showcase_native_disabled" :label="__('ui-kit::showcase.ui_disabled')" :disabled="true">
        <option value="free">{{ __('ui-kit::showcase.ui_option_free') }}</option>
    </x-ui.native-select>
</div>
</section>
