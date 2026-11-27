<section id="drawer" data-ui-component="drawer" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_drawer') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.drawer id="showcase-drawer" :title="__('ui-kit::showcase.ui_drawer_title')" :description="__('ui-kit::showcase.ui_drawer_body')">
        <x-slot:trigger><x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_open_drawer') }}</x-ui.button></x-slot:trigger>
        <x-ui.slider name="showcase_drawer_goal" :value="60" :aria-label="__('ui-kit::showcase.ui_drawer_title')" />
        <x-slot:footer>
            <x-ui.button x-on:click="closeDrawer()">{{ __('ui-kit::showcase.save') }}</x-ui.button>
            <x-ui.button variant="outline" x-on:click="closeDrawer()">{{ __('ui-kit::showcase.cancel') }}</x-ui.button>
        </x-slot:footer>
    </x-ui.drawer>
</div>
</section>
