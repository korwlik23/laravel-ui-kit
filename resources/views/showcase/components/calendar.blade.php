<section id="calendar" data-ui-component="calendar" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_calendar') }}</h2>
<div class="{{ $panelClass }} flex flex-wrap items-start gap-6">
    <x-ui.calendar name="showcase_date" value="2026-11-27" />
    <div class="space-y-2">
        <p class="text-sm font-medium">{{ __('ui-kit::showcase.ui_date_range') }}</p>
        <x-ui.calendar name="showcase_range" mode="range" value="2026-11-10" end="2026-11-18" />
    </div>
</div>
</section>
