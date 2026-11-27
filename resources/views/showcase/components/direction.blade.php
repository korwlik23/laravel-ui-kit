<section id="direction" data-ui-component="direction" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_direction') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.direction direction="ltr" class="space-y-3">
        <p class="text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_direction_ltr') }}</p>
        <x-ui.message align="start">
            <x-ui.message-avatar :initials="__('ui-kit::showcase.ui_sample_initials_assistant')" />
            <x-ui.message-content>
                <x-ui.bubble from="assistant">{{ __('ui-kit::showcase.ui_direction_sample') }}</x-ui.bubble>
            </x-ui.message-content>
        </x-ui.message>
    </x-ui.direction>
    <x-ui.direction direction="rtl" class="space-y-3">
        <p class="text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_direction_rtl') }}</p>
        <x-ui.message align="start">
            <x-ui.message-avatar :initials="__('ui-kit::showcase.ui_sample_initials_assistant')" />
            <x-ui.message-content>
                <x-ui.bubble from="assistant">{{ __('ui-kit::showcase.ui_direction_sample') }}</x-ui.bubble>
            </x-ui.message-content>
        </x-ui.message>
    </x-ui.direction>
</div>
</section>
