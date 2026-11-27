<section id="item" data-ui-component="item" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_item') }}</h2>
<div class="{{ $panelClass }} space-y-4">
    @foreach(['default', 'outline', 'muted'] as $itemVariant)
        <x-ui.item :variant="$itemVariant">
            <x-ui.item-media variant="icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </x-ui.item-media>
            <x-ui.item-content>
                <x-ui.item-title>{{ __('ui-kit::showcase.ui_item_title') }} <span class="text-xs font-normal text-muted-foreground">{{ $itemVariant }}</span></x-ui.item-title>
                <x-ui.item-description>{{ __('ui-kit::showcase.ui_item_description') }}</x-ui.item-description>
            </x-ui.item-content>
            <x-ui.item-actions>
                <x-ui.button size="sm" variant="outline">{{ __('ui-kit::showcase.ui_item_invite') }}</x-ui.button>
            </x-ui.item-actions>
        </x-ui.item>
    @endforeach
    <x-ui.item size="sm" variant="outline">
        <x-ui.item-media variant="image">
            <span class="flex size-full items-center justify-center bg-muted text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_avatar_sample_name') }}</span>
        </x-ui.item-media>
        <x-ui.item-content>
            <x-ui.item-title>{{ __('ui-kit::showcase.ui_item_title') }}</x-ui.item-title>
        </x-ui.item-content>
    </x-ui.item>
</div>
</section>
