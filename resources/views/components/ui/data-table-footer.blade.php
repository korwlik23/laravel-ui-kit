@props(['selectable' => false])

<div data-slot="data-table-footer" class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
    @if($selectable)
        <p class="text-muted-foreground" x-text="fmt(labels.selected, { selected: selected.length, total: rowCount })"></p>
    @endif
    <div class="flex flex-wrap items-center gap-3 sm:ml-auto">
        <p class="tabular-nums text-muted-foreground" x-text="fmt(labels.range, { from: rangeFrom, to: rangeTo, total: matched })"></p>
        <p class="tabular-nums text-muted-foreground" x-text="fmt(labels.page, { current: page, total: pageCount })"></p>
        <div class="flex items-center gap-1">
            <x-ui.button size="sm" variant="outline"
                aria-label="{{ __('ui-kit::ui.ui_previous_page') }}"
                x-bind:disabled="page <= 1"
                x-on:click="goTo(page - 1)">{{ __('ui-kit::ui.ui_previous') }}</x-ui.button>
            <x-ui.button size="sm" variant="outline"
                aria-label="{{ __('ui-kit::ui.ui_next_page') }}"
                x-bind:disabled="page >= pageCount"
                x-on:click="goTo(page + 1)">{{ __('ui-kit::ui.ui_next') }}</x-ui.button>
        </div>
    </div>
</div>
