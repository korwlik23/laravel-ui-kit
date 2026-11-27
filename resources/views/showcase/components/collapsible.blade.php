<section id="collapsible" data-ui-component="collapsible" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_collapsible') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.collapsible class="max-w-sm space-y-3">
        <div class="flex items-center justify-between gap-4">
            <h3 class="text-sm font-semibold">{{ __('ui-kit::showcase.ui_collapsible_title') }}</h3>
            <x-ui.collapsible-trigger class="rounded-md border px-3 py-1.5 hover:bg-accent">{{ __('ui-kit::showcase.ui_toggle_details') }}</x-ui.collapsible-trigger>
        </div>
        <div class="rounded-md border px-4 py-2 text-sm">{{ __('ui-kit::showcase.ui_sample_user') }}</div>
        <x-ui.collapsible-content class="space-y-2">
            <div class="rounded-md border px-4 py-2 text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_collapsible_body') }}</div>
        </x-ui.collapsible-content>
    </x-ui.collapsible>
</div>
</section>
