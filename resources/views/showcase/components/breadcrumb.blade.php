<section id="breadcrumb" data-ui-component="breadcrumb" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_breadcrumb') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.breadcrumb>
        <x-ui.breadcrumb-item href="{{ url('/') }}">{{ __('ui-kit::showcase.ui_breadcrumb_home') }}</x-ui.breadcrumb-item>
        <x-ui.breadcrumb-separator />
        <x-ui.breadcrumb-item href="{{ url('/ui-component') }}">{{ __('ui-kit::showcase.ui_breadcrumb_components') }}</x-ui.breadcrumb-item>
        <x-ui.breadcrumb-separator />
        <x-ui.breadcrumb-item :current="true">{{ __('ui-kit::showcase.ui_typography') }}</x-ui.breadcrumb-item>
    </x-ui.breadcrumb>
</div>
</section>
