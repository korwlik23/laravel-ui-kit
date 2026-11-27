{{--
    mobileCards — below 640px each row stacks as a label/value card. Cell labels come from
    <x-ui.td label="..."> or are filled in from the <th> text by ui-kit.js. The default is
    config('ui-kit.table.mobile_cards').
--}}
@props([
    'card' => true,
    'mobileCards' => null,
])

@php
    $mobileCards ??= (bool) config('ui-kit.table.mobile_cards', false);
@endphp

<div data-slot="table-container" {{ $attributes->merge(['class' => ($card ? 'rounded-md border ' : '') . 'relative w-full overflow-x-auto']) }}>
    <table data-slot="table" class="w-full caption-bottom text-sm{{ $mobileCards ? ' table-responsive-cards' : '' }}">
        @isset($head)
            <thead data-slot="table-header" class="[&_tr]:border-b">
                <tr>{{ $head }}</tr>
            </thead>
        @endisset
        <tbody data-slot="table-body" class="[&_tr:last-child]:border-0">{{ $slot }}</tbody>
        @isset($foot)<tfoot data-slot="table-footer" class="border-t bg-muted/50 font-medium [&>tr]:last:border-b-0">{{ $foot }}</tfoot>@endisset
    </table>
    @isset($pagination)<div data-slot="table-pagination" class="border-t p-2">{{ $pagination }}</div>@endisset
</div>
