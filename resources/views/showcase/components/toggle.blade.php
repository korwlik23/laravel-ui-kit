<section id="toggle" data-ui-component="toggle" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_toggle') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <div class="flex flex-wrap items-center gap-3">
        <x-ui.toggle :pressed="true">{{ __('ui-kit::showcase.ui_bold') }}</x-ui.toggle>
        <x-ui.toggle variant="outline">{{ __('ui-kit::showcase.ui_italic') }}</x-ui.toggle>
        <x-ui.toggle variant="outline" size="sm">{{ __('ui-kit::showcase.ui_underline') }}</x-ui.toggle>
        <x-ui.toggle variant="outline" size="lg">{{ __('ui-kit::showcase.ui_bold') }}</x-ui.toggle>
        <x-ui.toggle :disabled="true">{{ __('ui-kit::showcase.ui_disabled') }}</x-ui.toggle>
    </div>
    <form class="flex flex-wrap items-center gap-3">
        <x-ui.toggle name="showcase_toggle_bold" value="1" variant="outline">{{ __('ui-kit::showcase.ui_bold') }}</x-ui.toggle>
        <x-ui.toggle name="showcase_toggle_italic" value="1" :pressed="true" variant="outline">{{ __('ui-kit::showcase.ui_italic') }}</x-ui.toggle>
    </form>
</div>
</section>
