<section id="empty" data-ui-component="empty" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_empty') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.empty :title="__('ui-kit::showcase.no_data')" :description="__('ui-kit::showcase.ui_empty_description')">
        <x-slot:action><x-ui.button>{{ __('ui-kit::showcase.add_user') }}</x-ui.button></x-slot:action>
    </x-ui.empty>
</div>
</section>
