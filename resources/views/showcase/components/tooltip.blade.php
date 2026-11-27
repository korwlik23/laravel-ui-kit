<section id="tooltip" data-ui-component="tooltip" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_tooltip') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.tooltip :content="__('ui-kit::showcase.ui_tooltip_content')"><x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_hover_or_focus') }}</x-ui.button></x-ui.tooltip>
</div>
</section>
