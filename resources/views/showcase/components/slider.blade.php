<section id="slider" data-ui-component="slider" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_slider') }}</h2>
<div class="{{ $panelClass }} grid gap-8 md:grid-cols-2">
    <div class="space-y-3">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_volume') }}</p>
        <x-ui.slider name="showcase_volume" :value="40" unit="%" :aria-label="__('ui-kit::showcase.ui_volume')" />
    </div>
    <div class="space-y-3">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_price_range') }}</p>
        <x-ui.slider name="showcase_price" :range="true" :value="20" :value-end="80" unit="%" />
    </div>
    <div class="space-y-3">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_size_sm') }}</p>
        <x-ui.slider name="showcase_step" :value="30" :step="5" :aria-label="__('ui-kit::showcase.ui_size_sm')" />
    </div>
    <div class="space-y-3">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_disabled') }}</p>
        <x-ui.slider name="showcase_slider_disabled" :value="60" :disabled="true" :aria-label="__('ui-kit::showcase.ui_disabled')" />
    </div>
</div>
</section>
