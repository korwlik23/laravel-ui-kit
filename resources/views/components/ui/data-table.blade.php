@props([
    'columns' => [],
    'rows' => [],
    'selectable' => false,
    'searchable' => false,
    'pageSize' => 10,
])

@php
    $columns = array_values($columns);
    $rows = array_values($rows);
    $js = fn ($value) => \Illuminate\Support\Js::from($value);
    $colSpan = count($columns) + ($selectable ? 1 : 0);
    $checkboxClass = 'size-4 cursor-pointer rounded border-input accent-primary outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50';
    $sortButtonClass = 'inline-flex items-center gap-1 rounded-sm outline-none hover:text-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50';
    $config = [
        'rowCount' => count($rows),
        'pageSize' => max(1, (int) $pageSize),
        'labels' => [
            'selected' => __('ui-kit::ui.ui_selected_rows'),
            'range' => __('ui-kit::ui.ui_showing_range'),
            'page' => __('ui-kit::ui.ui_page_of'),
        ],
    ];
@endphp

<div data-slot="data-table" x-data="uiDataTable({{ $js($config) }})" {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @if($searchable)
        <x-ui.data-table-toolbar />
    @endif

    <x-ui.table>
        <x-slot:head>
            @if($selectable)
                <th scope="col" class="w-10 px-5 py-3">
                    <input type="checkbox" class="{{ $checkboxClass }}" aria-label="{{ __('ui-kit::ui.select_all') }}"
                        x-bind:checked="allSelected()" x-effect="$el.indeterminate = someSelected()" x-on:change="toggleAll($el.checked)">
                </th>
            @endif
            @foreach($columns as $column)
                @php
                    $key = $column['key'];
                    $align = $column['align'] ?? 'left';
                @endphp
                @if($column['sortable'] ?? false)
                    <x-ui.th :align="$align" x-bind:aria-sort="ariaSort({{ $js($key) }})">
                        <button type="button" class="{{ $sortButtonClass }}" x-on:click="sortBy({{ $js($key) }})"
                            aria-label="{{ __('ui-kit::ui.ui_sort_by', ['column' => $column['label']]) }}">
                            {{ $column['label'] }}
                            <svg class="size-3 transition-transform" x-bind:class="sortKey === {{ $js($key) }} ? (sortDir === 'desc' ? 'rotate-180' : '') : 'opacity-30'" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                        </button>
                    </x-ui.th>
                @else
                    <x-ui.th :align="$align">{{ $column['label'] }}</x-ui.th>
                @endif
            @endforeach
        </x-slot:head>

        @foreach($rows as $index => $row)
            @php
                $values = [];
                foreach ($columns as $column) {
                    $values[$column['key']] = $row[$column['key']] ?? '';
                }
            @endphp
            <x-ui.tr data-row="1" data-index="{{ $index }}" data-sort="{{ json_encode($values) }}"
                data-search="{{ mb_strtolower(implode(' ', array_map('strval', $values))) }}"
                x-bind:data-state="selected.includes({{ $index }}) ? 'selected' : null"
                class="data-[state=selected]:bg-muted">
                @if($selectable)
                    <x-ui.td class="w-10">
                        <input type="checkbox" class="{{ $checkboxClass }}"
                            aria-label="{{ __('ui-kit::ui.ui_select_row', ['row' => $index + 1]) }}"
                            x-bind:checked="selected.includes({{ $index }})" x-on:change="toggleRow({{ $index }}, $el.checked)">
                    </x-ui.td>
                @endif
                @foreach($columns as $column)
                    <x-ui.td :align="$column['align'] ?? 'left'" :label="$column['label']">{{ $values[$column['key']] }}</x-ui.td>
                @endforeach
            </x-ui.tr>
        @endforeach

        <x-ui.tr data-empty-row="1" x-show="matched === 0">
            <x-ui.td colspan="{{ $colSpan }}" align="center" class="py-10 text-muted-foreground">
                {{ count($rows) ? __('ui-kit::ui.ui_no_results') : __('ui-kit::ui.no_data') }}
            </x-ui.td>
        </x-ui.tr>

        <x-slot:pagination>
            <x-ui.data-table-footer :selectable="$selectable" />
        </x-slot:pagination>
    </x-ui.table>

    @once
        @include('ui-kit::components.ui.data-table-script')
    @endonce
</div>
