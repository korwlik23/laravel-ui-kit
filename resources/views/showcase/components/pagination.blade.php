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

<section id="pagination" data-ui-component="pagination" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_pagination') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.pagination :paginator="$demoPaginator" />
    <x-ui.pagination>
        <x-ui.pagination-content>
            <x-ui.pagination-item>
                <x-ui.pagination-previous href="{{ url('/ui-component') }}" />
            </x-ui.pagination-item>
            <x-ui.pagination-item>
                <x-ui.pagination-link href="{{ url('/ui-component') }}">1</x-ui.pagination-link>
            </x-ui.pagination-item>
            <x-ui.pagination-item>
                <x-ui.pagination-link href="{{ url('/ui-component') }}" :active="true">2</x-ui.pagination-link>
            </x-ui.pagination-item>
            <x-ui.pagination-item>
                <x-ui.pagination-ellipsis />
            </x-ui.pagination-item>
            <x-ui.pagination-item>
                <x-ui.pagination-next />
            </x-ui.pagination-item>
        </x-ui.pagination-content>
    </x-ui.pagination>
</div>
</section>
