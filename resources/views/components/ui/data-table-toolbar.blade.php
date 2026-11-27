<div data-slot="data-table-toolbar" class="flex items-center gap-2">
    <input type="search"
        class="h-9 w-full max-w-sm rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
        placeholder="{{ __('ui-kit::ui.ui_filter_rows') }}"
        aria-label="{{ __('ui-kit::ui.ui_filter_rows') }}"
        x-on:input="query = $event.target.value; page = 1; render()">
</div>
