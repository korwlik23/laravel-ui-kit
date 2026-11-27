<section id="toggle-group" data-ui-component="toggle-group" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_toggle_group') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.toggle-group type="single" value="center" name="showcase_align" :label="__('ui-kit::showcase.ui_text_alignment')">
        <x-ui.toggle-group-item value="left">{{ __('ui-kit::showcase.ui_align_left') }}</x-ui.toggle-group-item>
        <x-ui.toggle-group-item value="center">{{ __('ui-kit::showcase.ui_align_center') }}</x-ui.toggle-group-item>
        <x-ui.toggle-group-item value="right">{{ __('ui-kit::showcase.ui_align_right') }}</x-ui.toggle-group-item>
    </x-ui.toggle-group>
    <x-ui.toggle-group type="multiple" variant="outline" size="sm" :value="['bold']" name="showcase_styles" :label="__('ui-kit::showcase.ui_text_styles')">
        <x-ui.toggle-group-item value="bold">{{ __('ui-kit::showcase.ui_bold') }}</x-ui.toggle-group-item>
        <x-ui.toggle-group-item value="italic">{{ __('ui-kit::showcase.ui_italic') }}</x-ui.toggle-group-item>
        <x-ui.toggle-group-item value="underline" :disabled="true">{{ __('ui-kit::showcase.ui_underline') }}</x-ui.toggle-group-item>
    </x-ui.toggle-group>
</div>
</section>
