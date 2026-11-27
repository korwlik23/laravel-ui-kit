@props(['href' => null])

<x-ui.pagination-link :href="$href" :aria-label="__('ui-kit::ui.ui_next')" class="gap-1 px-2.5">
    <span class="hidden sm:block">{{ __('ui-kit::ui.ui_next') }}</span>
    <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
    </svg>
</x-ui.pagination-link>
