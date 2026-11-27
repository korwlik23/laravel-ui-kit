@props(['label' => null])

<nav aria-label="{{ $label ?? __('ui-kit::ui.ui_breadcrumb_label') }}" data-slot="breadcrumb" {{ $attributes }}>
    <ol data-slot="breadcrumb-list" class="flex flex-wrap items-center gap-1.5 text-sm break-words text-muted-foreground sm:gap-2.5">{{ $slot }}</ol>
</nav>
