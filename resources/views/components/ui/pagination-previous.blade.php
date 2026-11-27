@props(['href' => null])

<x-ui.pagination-link :href="$href" :aria-label="__('ui-kit::ui.ui_previous')" class="gap-1 px-2.5">
    <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
    </svg>
    <span class="hidden sm:block">{{ __('ui-kit::ui.ui_previous') }}</span>
</x-ui.pagination-link>
