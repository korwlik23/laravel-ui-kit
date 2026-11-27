<section id="resizable" data-ui-component="resizable" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_resizable') }}</h2>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_horizontal') }}</p>
        <x-ui.resizable direction="horizontal">
            <x-ui.resizable-panel :default-size="30" :min-size="15">{{ __('ui-kit::showcase.ui_panel_label', ['number' => 1]) }}</x-ui.resizable-panel>
            <x-ui.resizable-handle :with-handle="true" />
            <x-ui.resizable-panel :default-size="40" :min-size="20">{{ __('ui-kit::showcase.ui_panel_label', ['number' => 2]) }}</x-ui.resizable-panel>
            <x-ui.resizable-handle />
            <x-ui.resizable-panel :min-size="15">{{ __('ui-kit::showcase.ui_panel_label', ['number' => 3]) }}</x-ui.resizable-panel>
        </x-ui.resizable>
    </div>
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_vertical') }}</p>
        <x-ui.resizable direction="vertical">
            <x-ui.resizable-panel :default-size="50">{{ __('ui-kit::showcase.ui_panel_label', ['number' => 1]) }}</x-ui.resizable-panel>
            <x-ui.resizable-handle :with-handle="true" />
            <x-ui.resizable-panel :default-size="50">{{ __('ui-kit::showcase.ui_panel_label', ['number' => 2]) }}</x-ui.resizable-panel>
        </x-ui.resizable>
    </div>
</div>
</section>
