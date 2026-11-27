<section id="progress" data-ui-component="progress" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_progress') }}</h2>
<div class="{{ $panelClass }} space-y-5">
    <div class="space-y-2">
        <div class="flex items-center justify-between text-sm">
            <span>{{ __('ui-kit::showcase.ui_progress_label') }}</span>
            <span class="tabular-nums text-muted-foreground">30%</span>
        </div>
        <x-ui.progress :value="30" :label="__('ui-kit::showcase.ui_progress_label')" />
    </div>
    <x-ui.progress :value="60" :label="__('ui-kit::showcase.ui_progress_label')" />
    <x-ui.progress :value="100" :label="__('ui-kit::showcase.ui_progress_label')" />
</div>
</section>
