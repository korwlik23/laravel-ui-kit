<section id="scroll-area" data-ui-component="scroll-area" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_scroll_area') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.scroll-area class="h-48 max-w-md" :label="__('ui-kit::showcase.ui_scroll_area_label')">
        <div class="space-y-3 text-sm">
            @for($line = 1; $line <= 12; $line++)
                <p>{{ __('ui-kit::showcase.ui_scroll_area_line', ['number' => $line]) }}</p>
            @endfor
        </div>
    </x-ui.scroll-area>
</div>
</section>
