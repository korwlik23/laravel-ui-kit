<section id="card" data-ui-component="card" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_card') }}</h2>
<div class="grid gap-4 md:grid-cols-2">
    <x-ui.card :title="__('ui-kit::showcase.settings')" :description="__('ui-kit::showcase.ui_card_body')">
        <p class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.starter_dashboard_intro') }}</p>
    </x-ui.card>
    <x-ui.card :title="__('ui-kit::showcase.users_label')">
        <x-slot:actions><x-ui.button size="sm" variant="outline">{{ __('ui-kit::showcase.edit') }}</x-ui.button></x-slot:actions>
        <p class="text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_card_body') }}</p>
    </x-ui.card>
</div>
</section>
