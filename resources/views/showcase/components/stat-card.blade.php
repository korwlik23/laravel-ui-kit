<section id="stat-card" data-ui-component="stat-card" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_stat_card') }}</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-ui.stat-card :label="__('ui-kit::showcase.total_users')" value="1,284" />
    <x-ui.stat-card :label="__('ui-kit::showcase.ui_active_now')" value="42" color="emerald" trend="+12%" />
    <x-ui.stat-card :label="__('ui-kit::showcase.ui_mrr')" value="฿128,450" color="indigo" />
    <x-ui.stat-card :label="__('ui-kit::showcase.ui_error_count')" value="3" color="red" :trend-up="false" trend="-5%" />
</div>
</section>
