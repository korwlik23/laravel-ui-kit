<section id="separator" data-ui-component="separator" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_separator') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <div class="space-y-3">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_separator_blog') }}</p>
        <x-ui.separator />
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_separator_docs') }}</p>
        <x-ui.separator />
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_separator_source') }}</p>
    </div>
    <div class="flex h-5 items-center gap-4 text-sm">
        <span>{{ __('ui-kit::showcase.ui_separator_blog') }}</span>
        <x-ui.separator orientation="vertical" />
        <span>{{ __('ui-kit::showcase.ui_separator_docs') }}</span>
        <x-ui.separator orientation="vertical" :decorative="true" />
        <span>{{ __('ui-kit::showcase.ui_separator_source') }}</span>
    </div>
</div>
</section>
