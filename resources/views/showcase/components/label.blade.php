<section id="label" data-ui-component="label" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_label') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <div class="flex items-center gap-3">
        <input id="showcase_label_newsletter" type="checkbox" class="size-4 rounded border-input accent-primary">
        <x-ui.label for="showcase_label_newsletter">{{ __('ui-kit::showcase.ui_label_newsletter') }}</x-ui.label>
    </div>
    <div class="grid gap-2">
        <x-ui.label for="showcase_label_email">{{ __('ui-kit::showcase.email') }}</x-ui.label>
        <input id="showcase_label_email" type="email" class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
    </div>
</div>
</section>
