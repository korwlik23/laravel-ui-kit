@props(['paginator' => null])

@php
    $pageItems = [];
    if ($paginator) {
        $current = $paginator->currentPage();
        $last = max(1, $paginator->lastPage());
        $pageNumbers = collect([1, $last, $current - 1, $current, $current + 1])
            ->filter(fn ($page) => $page >= 1 && $page <= $last)
            ->unique()
            ->sort()
            ->values();
        $previousPage = null;
        foreach ($pageNumbers as $page) {
            if ($previousPage !== null && $page - $previousPage > 1) {
                $pageItems[] = 'ellipsis';
            }
            $pageItems[] = $page;
            $previousPage = $page;
        }
    }
@endphp

<nav
    role="navigation"
    aria-label="{{ __('ui-kit::ui.ui_pagination') }}"
    data-slot="pagination"
    {{ $attributes->merge(['class' => 'mx-auto flex w-full justify-center']) }}
>
    @if($paginator)
        <x-ui.pagination-content>
            <x-ui.pagination-item>
                <x-ui.pagination-previous :href="$paginator->previousPageUrl()" />
            </x-ui.pagination-item>
            @foreach($pageItems as $item)
                <x-ui.pagination-item>
                    @if($item === 'ellipsis')
                        <x-ui.pagination-ellipsis />
                    @else
                        <x-ui.pagination-link
                            :href="$paginator->url($item)"
                            :active="$item === $current"
                            :aria-label="__('ui-kit::ui.ui_go_to_page', ['page' => $item])"
                        >{{ $item }}</x-ui.pagination-link>
                    @endif
                </x-ui.pagination-item>
            @endforeach
            <x-ui.pagination-item>
                <x-ui.pagination-next :href="$paginator->nextPageUrl()" />
            </x-ui.pagination-item>
        </x-ui.pagination-content>
    @else
        {{ $slot }}
    @endif
</nav>
