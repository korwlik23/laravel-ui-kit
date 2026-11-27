<section id="field" data-ui-component="field" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_field') }}</h2>
<div class="{{ $panelClass }} grid gap-8 md:grid-cols-2">
    <x-ui.field-set>
        <x-ui.field-legend>{{ __('ui-kit::showcase.ui_payment_method') }}</x-ui.field-legend>
        <x-ui.field-description>{{ __('ui-kit::showcase.ui_field_description') }}</x-ui.field-description>
        <x-ui.field-group>
            <x-ui.field>
                <x-ui.field-label for="showcase_field_name">{{ __('ui-kit::showcase.name') }}</x-ui.field-label>
                <x-ui.input name="showcase_field_name" id="showcase_field_name" />
                <x-ui.field-description>{{ __('ui-kit::showcase.ui_field_email_hint') }}</x-ui.field-description>
            </x-ui.field>
            <x-ui.field :invalid="true">
                <x-ui.field-label for="showcase_field_email" :required="true">{{ __('ui-kit::showcase.email') }}</x-ui.field-label>
                <x-ui.input name="showcase_field_email" id="showcase_field_email" type="email" aria-invalid="true" aria-describedby="showcase_field_email_error" />
                <x-ui.field-error id="showcase_field_email_error" :errors="[__('ui-kit::showcase.ui_required')]" />
            </x-ui.field>
            <x-ui.field orientation="horizontal">
                <input id="showcase_field_updates" type="checkbox" name="showcase_field_updates" class="h-4 w-4 rounded border-input accent-primary">
                <x-ui.field-label for="showcase_field_updates">{{ __('ui-kit::showcase.ui_enable_updates') }}</x-ui.field-label>
            </x-ui.field>
        </x-ui.field-group>
    </x-ui.field-set>
    <div class="space-y-6">
        <x-ui.field-separator>{{ __('ui-kit::showcase.ui_or_continue') }}</x-ui.field-separator>
        <x-ui.field :invalid="true">
            <x-ui.field-label for="showcase_field_multi">{{ __('ui-kit::showcase.ui_field_description') }}</x-ui.field-label>
            <x-ui.input name="showcase_field_multi" id="showcase_field_multi" aria-invalid="true" />
            <x-ui.field-error :errors="[__('ui-kit::showcase.ui_required'), __('ui-kit::showcase.ui_invalid_code')]" />
        </x-ui.field>
    </div>
</div>
</section>
