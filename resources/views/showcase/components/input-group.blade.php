<section id="input-group" data-ui-component="input-group" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_input_group') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.input-group>
        <x-ui.input-group-addon>{{ __('ui-kit::showcase.ui_url_prefix') }}</x-ui.input-group-addon>
        <x-ui.input-group-input name="showcase_group_site" :aria-label="__('ui-kit::showcase.name')" :placeholder="__('ui-kit::showcase.ui_sample_company')" />
    </x-ui.input-group>
    <x-ui.input-group>
        <x-ui.input-group-input name="showcase_group_domain" :aria-label="__('ui-kit::showcase.name')" :placeholder="__('ui-kit::showcase.ui_sample_company')" />
        <x-ui.input-group-addon align="inline-end">{{ __('ui-kit::showcase.ui_domain_suffix') }}</x-ui.input-group-addon>
    </x-ui.input-group>
    <x-ui.input-group>
        <x-ui.input-group-input name="showcase_group_search" type="search" :aria-label="__('ui-kit::showcase.search')" :placeholder="__('ui-kit::showcase.search')" />
        <x-ui.input-group-text>{{ __('ui-kit::showcase.ui_optional') }}</x-ui.input-group-text>
    </x-ui.input-group>
    <x-ui.input-group>
        <x-ui.input-group-input name="showcase_group_invalid" :aria-label="__('ui-kit::showcase.email')" aria-invalid="true" />
    </x-ui.input-group>
    <x-ui.input-group>
        <x-ui.input-group-input name="showcase_group_disabled" :aria-label="__('ui-kit::showcase.name')" disabled />
    </x-ui.input-group>
</div>
</section>
