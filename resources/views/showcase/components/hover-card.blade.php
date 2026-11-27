<section id="hover-card" data-ui-component="hover-card" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_hover_card') }}</h2>
<div class="{{ $panelClass }}">
    <div class="text-sm">
        <x-ui.hover-card>
            <x-slot:trigger>{{ __('ui-kit::showcase.ui_hover_or_focus') }}</x-slot:trigger>
            <p class="text-sm font-semibold">{{ __('ui-kit::showcase.ui_sample_user') }}</p>
            <p class="mt-1 text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_hover_card_body') }}</p>
        </x-ui.hover-card>
    </div>
</div>
</section>
