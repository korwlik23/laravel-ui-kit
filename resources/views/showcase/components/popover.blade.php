@php
    $demoPaginator = new \Illuminate\Pagination\LengthAwarePaginator(range(1, 10), 120, 10, 3, ['path' => url('/ui-component')]);
    $inputClass = 'h-8 w-full rounded-md border border-input bg-transparent px-2.5 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50';
    $sideLabels = [
        'top' => __('ui-kit::showcase.ui_side_top'),
        'right' => __('ui-kit::showcase.ui_side_right'),
        'bottom' => __('ui-kit::showcase.ui_side_bottom'),
        'left' => __('ui-kit::showcase.ui_side_left'),
    ];
@endphp

<section id="popover" data-ui-component="popover" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_popover') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap gap-4">
    <x-ui.popover align="start">
        <x-slot:trigger>{{ __('ui-kit::showcase.ui_open_popover') }}</x-slot:trigger>
        <div class="space-y-3">
            <div>
                <h3 class="text-sm font-medium">{{ __('ui-kit::showcase.ui_popover_title') }}</h3>
                <p class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_popover_body') }}</p>
            </div>
            <div class="grid grid-cols-3 items-center gap-2 text-sm">
                <label for="popover-width" class="col-span-1">{{ __('ui-kit::showcase.ui_width') }}</label>
                <input id="popover-width" type="text" value="100%" class="{{ $inputClass }} col-span-2">
                <label for="popover-height" class="col-span-1">{{ __('ui-kit::showcase.ui_height') }}</label>
                <input id="popover-height" type="text" value="25px" class="{{ $inputClass }} col-span-2">
            </div>
        </div>
    </x-ui.popover>
    <x-ui.popover align="center" side="top">
        <x-slot:trigger>{{ __('ui-kit::showcase.ui_open_popover') }}</x-slot:trigger>
        <p class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_popover_body') }}</p>
    </x-ui.popover>
</div>
</section>
