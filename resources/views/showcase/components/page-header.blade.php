<section id="page-header" data-ui-component="page-header" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_page_header') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.page-header :title="__('ui-kit::showcase.dashboard')" :description="__('ui-kit::showcase.starter_dashboard_intro')" :back="url('/')">
        <x-slot:actions><x-ui.button size="sm">{{ __('ui-kit::showcase.save') }}</x-ui.button></x-slot:actions>
    </x-ui.page-header>
</div>
</section>
