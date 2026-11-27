<section id="button-group" data-ui-component="button-group" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_button_group') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.button-group :label="__('ui-kit::showcase.ui_pagination')">
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_previous') }}</x-ui.button>
        <x-ui.button variant="outline">1</x-ui.button>
        <x-ui.button variant="outline">2</x-ui.button>
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_next') }}</x-ui.button>
    </x-ui.button-group>
    <x-ui.button-group orientation="vertical" :label="__('ui-kit::showcase.ui_orientation')">
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_align_left') }}</x-ui.button>
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_align_center') }}</x-ui.button>
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_align_right') }}</x-ui.button>
    </x-ui.button-group>
    <x-ui.button-group :label="__('ui-kit::showcase.ui_text_alignment')">
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_bold') }}</x-ui.button>
        <x-ui.button-group-separator />
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_italic') }}</x-ui.button>
        <x-ui.button-group-separator />
        <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_underline') }}</x-ui.button>
    </x-ui.button-group>
</div>
</section>
