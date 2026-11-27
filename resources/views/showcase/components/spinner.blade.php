<section id="spinner" data-ui-component="spinner" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_spinner') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap items-center gap-6">
    <x-ui.spinner size="sm" />
    <x-ui.spinner />
    <x-ui.spinner size="lg" />
    <span class="inline-flex items-center gap-2 text-sm text-muted-foreground">
        <x-ui.spinner size="sm" />
        {{ __('ui-kit::showcase.ui_spinner_saving') }}
    </span>
</div>
</section>
