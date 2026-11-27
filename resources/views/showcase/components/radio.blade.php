<section id="radio" data-ui-component="radio" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_radio') }}</h2>
<div class="{{ $panelClass }} grid gap-3 sm:grid-cols-2">
    <x-ui.radio name="showcase_visibility" value="private" :label="__('ui-kit::showcase.ui_private')" :checked="true" />
    <x-ui.radio name="showcase_visibility" value="team" :label="__('ui-kit::showcase.ui_team')" />
    <x-ui.radio name="showcase_visibility" value="disabled" :label="__('ui-kit::showcase.ui_disabled')" :disabled="true" />
</div>
</section>
