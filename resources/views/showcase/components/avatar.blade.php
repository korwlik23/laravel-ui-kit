<section id="avatar" data-ui-component="avatar" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_avatar') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <div>
        <p class="mb-3 text-xs font-bold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_sizes') }}</p>
        <div class="flex flex-wrap items-center gap-4">
            <x-ui.avatar size="sm" :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
            <x-ui.avatar :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
            <x-ui.avatar size="lg" :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
        </div>
    </div>
    <div>
        <p class="mb-3 text-xs font-bold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_variants') }}</p>
        <div class="flex flex-wrap items-center gap-6">
            <x-ui.avatar :src="'data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 40 40%27%3E%3Crect width=%2740%27 height=%2740%27 fill=%27%2364748b%27/%3E%3C/svg%3E'" :alt="__('ui-kit::showcase.ui_avatar_alt')" :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
            <x-ui.avatar :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
            <x-ui.avatar-group :count="3">
                <x-ui.avatar :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
                <x-ui.avatar :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
                <x-ui.avatar :fallback="__('ui-kit::showcase.ui_avatar_sample_name')" />
            </x-ui.avatar-group>
        </div>
    </div>
</div>
</section>
