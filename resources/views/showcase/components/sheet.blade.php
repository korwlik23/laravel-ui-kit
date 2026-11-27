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

<section id="sheet" data-ui-component="sheet" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_sheet') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap gap-3">
    @foreach($sideLabels as $side => $label)
        <x-ui.sheet id="showcase-sheet-{{ $side }}" :side="$side">
            <x-slot:trigger><x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_open_sheet') }} ({{ $label }})</x-ui.button></x-slot:trigger>
            <x-slot:title>{{ __('ui-kit::showcase.ui_sheet_title') }}</x-slot:title>
            <x-slot:description>{{ __('ui-kit::showcase.ui_sheet_body') }}</x-slot:description>
            <x-slot:footer>
                <x-ui.button variant="outline" x-on:click="closeSheet()">{{ __('ui-kit::showcase.cancel') }}</x-ui.button>
                <x-ui.button x-on:click="closeSheet()">{{ __('ui-kit::showcase.save') }}</x-ui.button>
            </x-slot:footer>
        </x-ui.sheet>
    @endforeach
</div>
</section>
