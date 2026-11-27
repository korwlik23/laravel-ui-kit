@php
    $planOptions = [
        'free' => __('ui-kit::showcase.ui_option_free'),
        'starter' => __('ui-kit::showcase.ui_plan_starter'),
        'pro' => __('ui-kit::showcase.ui_option_pro'),
        'business' => __('ui-kit::showcase.ui_plan_business'),
        'enterprise' => __('ui-kit::showcase.ui_plan_enterprise'),
    ];
@endphp

<section id="combobox" data-ui-component="combobox" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_combobox') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap items-start gap-6">
    <x-ui.combobox name="showcase_plan" :options="$planOptions" value="pro" />
    <x-ui.combobox :options="$planOptions" :disabled="true" />
</div>
</section>
