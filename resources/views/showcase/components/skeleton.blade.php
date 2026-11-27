<section id="skeleton" data-ui-component="skeleton" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_skeleton') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.skeleton :lines="3" />
    <div class="flex items-center gap-3"><x-ui.spinner size="sm" :label="__('ui-kit::showcase.ui_loading')" /><span class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_loading') }}</span></div>
</div>
</section>
