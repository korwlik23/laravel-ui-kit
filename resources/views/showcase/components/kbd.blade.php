<section id="kbd" data-ui-component="kbd" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_kbd') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap items-center gap-6 text-sm">
    <span class="inline-flex items-center gap-2">
        {{ __('ui-kit::showcase.ui_kbd_search') }}
        <x-ui.kbd-group>
            <x-ui.kbd>{{ __('ui-kit::showcase.ui_kbd_ctrl') }}</x-ui.kbd>
            <x-ui.kbd>{{ __('ui-kit::showcase.ui_kbd_k') }}</x-ui.kbd>
        </x-ui.kbd-group>
    </span>
    <x-ui.kbd-group>
        <x-ui.kbd>{{ __('ui-kit::showcase.ui_kbd_shift') }}</x-ui.kbd>
        <x-ui.kbd>{{ __('ui-kit::showcase.ui_kbd_enter') }}</x-ui.kbd>
    </x-ui.kbd-group>
</div>
</section>
