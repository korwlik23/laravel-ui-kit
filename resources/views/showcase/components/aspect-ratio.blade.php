<section id="aspect-ratio" data-ui-component="aspect-ratio" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_aspect_ratio') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.aspect-ratio ratio="16 / 9" class="rounded-md bg-muted">
        <div class="flex size-full items-center justify-center text-sm text-muted-foreground">16 / 9 · {{ __('ui-kit::showcase.ui_aspect_ratio_preview') }}</div>
    </x-ui.aspect-ratio>
    <x-ui.aspect-ratio ratio="1 / 1" class="rounded-md bg-muted">
        <div class="flex size-full items-center justify-center text-sm text-muted-foreground">1 / 1 · {{ __('ui-kit::showcase.ui_aspect_ratio_preview') }}</div>
    </x-ui.aspect-ratio>
</div>
</section>
