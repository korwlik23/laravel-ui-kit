<section id="table" data-ui-component="table" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_table') }}</h2>
<x-ui.table>
    <x-slot:head>
        <x-ui.th>{{ __('ui-kit::showcase.name') }}</x-ui.th>
        <x-ui.th>{{ __('ui-kit::showcase.email') }}</x-ui.th>
        <x-ui.th>{{ __('ui-kit::showcase.status') }}</x-ui.th>
        <x-ui.th align="right">{{ __('ui-kit::showcase.actions') }}</x-ui.th>
    </x-slot:head>
    <x-ui.tr>
        <x-ui.td :label="__('ui-kit::showcase.name')" class="font-semibold">{{ __('ui-kit::showcase.ui_sample_user') }}</x-ui.td>
        <x-ui.td :label="__('ui-kit::showcase.email')" class="text-muted-foreground">sample@example.com</x-ui.td>
        <x-ui.td :label="__('ui-kit::showcase.status')"><x-ui.badge variant="success" :dot="true">{{ __('ui-kit::showcase.active') }}</x-ui.badge></x-ui.td>
        <x-ui.td :label="__('ui-kit::showcase.actions')" align="right"><x-ui.button size="sm" variant="ghost">{{ __('ui-kit::showcase.edit') }}</x-ui.button></x-ui.td>
    </x-ui.tr>
    <x-slot:pagination>
        <div class="flex items-center justify-end gap-2" aria-label="{{ __('ui-kit::showcase.ui_table') }}">
            <x-ui.button size="sm" variant="outline" aria-current="page">1</x-ui.button>
            <x-ui.button size="sm" variant="ghost">2</x-ui.button>
        </div>
    </x-slot:pagination>
</x-ui.table>
<div class="mt-4 grid gap-4 md:grid-cols-3">
    <div data-ui-state="loading" role="status" aria-busy="true" class="{{ $panelClass }} flex items-center gap-3">
        <x-ui.spinner size="sm" />
        <span class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_loading') }}</span>
    </div>
    <div data-ui-state="empty" class="{{ $panelClass }}">
        <x-ui.empty :title="__('ui-kit::showcase.ui_empty_state')" :description="__('ui-kit::showcase.ui_empty_description')" />
    </div>
    <div data-ui-state="error" role="alert" class="{{ $panelClass }}">
        <x-ui.alert variant="danger">{{ __('ui-kit::showcase.ui_alert_error') }}</x-ui.alert>
    </div>
</div>
</section>
