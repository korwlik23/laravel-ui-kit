<section id="button" data-ui-component="button" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_button') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <div>
        <p class="mb-3 text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_variants') }}</p>
        <div class="flex flex-wrap gap-3">
            <x-ui.button>{{ __('ui-kit::showcase.ui_primary') }}</x-ui.button>
            <x-ui.button variant="secondary">{{ __('ui-kit::showcase.ui_secondary') }}</x-ui.button>
            <x-ui.button variant="danger">{{ __('ui-kit::showcase.ui_danger') }}</x-ui.button>
            <x-ui.button variant="success">{{ __('ui-kit::showcase.ui_success') }}</x-ui.button>
            <x-ui.button variant="outline">{{ __('ui-kit::showcase.ui_outline') }}</x-ui.button>
            <x-ui.button variant="ghost">{{ __('ui-kit::showcase.ui_ghost') }}</x-ui.button>
        </div>
    </div>
    <div>
        <p class="mb-3 text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_states') }}</p>
        <div class="flex flex-wrap gap-3">
            <x-ui.button :loading="true">{{ __('ui-kit::showcase.ui_loading') }}</x-ui.button>
            <x-ui.button :disabled="true">{{ __('ui-kit::showcase.ui_disabled') }}</x-ui.button>
            <x-ui.button href="{{ url('/') }}">{{ __('ui-kit::showcase.ui_back_to_app') }}</x-ui.button>
        </div>
    </div>
</div>
</section>
