<section id="badge" data-ui-component="badge" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_badge') }}</h2>
<div class="{{ $panelClass }} space-y-4">
    {{-- shadcn variants --}}
    <div class="flex flex-wrap items-center gap-3">
        <x-ui.badge>{{ __('ui-kit::showcase.default') }}</x-ui.badge>
        <x-ui.badge variant="secondary">{{ __('ui-kit::showcase.ui_secondary') }}</x-ui.badge>
        <x-ui.badge variant="destructive">{{ __('ui-kit::showcase.ui_destructive') }}</x-ui.badge>
        <x-ui.badge variant="outline">{{ __('ui-kit::showcase.ui_outline') }}</x-ui.badge>
        <x-ui.badge size="md">{{ __('ui-kit::showcase.ui_option_pro') }}</x-ui.badge>
    </div>
    <x-ui.separator />
    {{-- Status badges (starter extra): one soft-tinted family --}}
    <div class="flex flex-wrap items-center gap-3">
        <x-ui.badge variant="success" :dot="true">{{ __('ui-kit::showcase.active') }}</x-ui.badge>
        <x-ui.badge variant="warning" :dot="true">{{ __('ui-kit::showcase.inactive') }}</x-ui.badge>
        <x-ui.badge variant="danger" :dot="true">{{ __('ui-kit::showcase.banned') }}</x-ui.badge>
        <x-ui.badge variant="info" :dot="true">{{ __('ui-kit::showcase.ui_info') }}</x-ui.badge>
    </div>
</div>
</section>
