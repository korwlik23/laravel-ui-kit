<section id="typography" data-ui-component="typography" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_typography') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.typography as="h1">{{ __('ui-kit::showcase.ui_typography_h1') }}</x-ui.typography>
    <x-ui.typography as="lead">{{ __('ui-kit::showcase.ui_typography_lead') }}</x-ui.typography>
    <x-ui.typography as="h2">{{ __('ui-kit::showcase.ui_typography_h2') }}</x-ui.typography>
    <x-ui.typography as="p">{{ __('ui-kit::showcase.ui_typography_p') }}</x-ui.typography>
    <x-ui.typography as="h3">{{ __('ui-kit::showcase.ui_typography_h3') }}</x-ui.typography>
    <x-ui.typography as="h4">{{ __('ui-kit::showcase.ui_typography_h4') }}</x-ui.typography>
    <x-ui.typography as="blockquote">{{ __('ui-kit::showcase.ui_typography_quote') }}</x-ui.typography>
    <x-ui.typography as="list">
        <li>{{ __('ui-kit::showcase.ui_typography_list_components') }}</li>
        <li>{{ __('ui-kit::showcase.ui_typography_list_dark_mode') }}</li>
        <li>{{ __('ui-kit::showcase.ui_typography_list_accessibility') }}</li>
    </x-ui.typography>
    <x-ui.typography as="large">{{ __('ui-kit::showcase.ui_typography_large') }}</x-ui.typography>
    <x-ui.typography as="muted">{{ __('ui-kit::showcase.ui_typography_muted') }}</x-ui.typography>
    <x-ui.typography as="small">{{ __('ui-kit::showcase.ui_typography_small') }}</x-ui.typography>
    <p class="mt-6">
        <x-ui.typography as="inline-code">{{ __('ui-kit::showcase.ui_typography_inline_code') }}</x-ui.typography>
    </p>
</div>
</section>
