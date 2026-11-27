@php
    $dataColumns = [
        ['key' => 'name', 'label' => __('ui-kit::showcase.name'), 'sortable' => true],
        ['key' => 'email', 'label' => __('ui-kit::showcase.email'), 'sortable' => true],
        ['key' => 'role', 'label' => __('ui-kit::showcase.role'), 'sortable' => true],
        ['key' => 'status', 'label' => __('ui-kit::showcase.status'), 'sortable' => true],
        ['key' => 'amount', 'label' => __('ui-kit::showcase.amount'), 'sortable' => true, 'align' => 'right'],
    ];
    $dataPeople = [
        ['Alex Morgan', 'admin', 'active', 1280],
        ['Jamie Lee', 'pro', 'active', 640],
        ['Sam Patel', 'free', 'inactive', 0],
        ['Taylor Kim', 'pro', 'active', 915],
        ['Chris Novak', 'free', 'active', 120],
        ['Riley Brooks', 'pro', 'inactive', 430],
        ['Morgan Diaz', 'admin', 'active', 2210],
        ['Jordan Ito', 'free', 'active', 75],
        ['Casey Wong', 'pro', 'active', 980],
        ['Drew Silva', 'free', 'inactive', 15],
        ['Quinn Park', 'pro', 'active', 560],
        ['Avery Chen', 'admin', 'active', 1745],
    ];
    $dataRoleLabels = ['admin' => __('ui-kit::showcase.ui_option_admin'), 'pro' => __('ui-kit::showcase.ui_option_pro'), 'free' => __('ui-kit::showcase.ui_option_free')];
    $dataStatusLabels = ['active' => __('ui-kit::showcase.active'), 'inactive' => __('ui-kit::showcase.inactive')];
    $dataRows = [];
    foreach ($dataPeople as [$name, $role, $status, $amount]) {
        $dataRows[] = [
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
            'role' => $dataRoleLabels[$role],
            'status' => $dataStatusLabels[$status],
            'amount' => $amount,
        ];
    }

    $dataMonths = [];
    $dataDesktop = [820, 932, 901, 1134, 1290, 1180];
    $dataMobile = [430, 512, 610, 655, 720, 804];
    foreach (range(1, 6) as $m) {
        $dataMonths[] = \Illuminate\Support\Carbon::create(2026, $m, 1)->locale(app()->getLocale())->translatedFormat('M');
    }
    $dataMonthRows = [];
    foreach ($dataMonths as $i => $month) {
        $dataMonthRows[] = ['month' => $month, 'desktop' => $dataDesktop[$i], 'mobile' => $dataMobile[$i]];
    }
    $dataTrafficSeries = [
        ['key' => 'desktop', 'label' => __('ui-kit::showcase.ui_series_desktop'), 'color' => 'chart-1'],
        ['key' => 'mobile', 'label' => __('ui-kit::showcase.ui_series_mobile'), 'color' => 'chart-2'],
    ];
    $dataShareRows = [
        ['device' => __('ui-kit::showcase.ui_series_desktop'), 'visitors' => 186],
        ['device' => __('ui-kit::showcase.ui_series_mobile'), 'visitors' => 305],
        ['device' => __('ui-kit::showcase.ui_series_tablet'), 'visitors' => 73],
        ['device' => __('ui-kit::showcase.ui_series_other'), 'visitors' => 37],
    ];
    $dataShareSeries = [['key' => 'visitors', 'label' => __('ui-kit::showcase.value'), 'color' => 'chart-1']];
@endphp

<section id="chart" data-ui-component="chart" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_chart') }}</h2>
<div class="grid gap-6 md:grid-cols-2">
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_chart_bar') }}</p>
        <x-ui.chart type="bar" :data="$dataMonthRows" :series="$dataTrafficSeries" x="month" :height="260" :label="__('ui-kit::showcase.ui_chart_bar')" />
    </div>
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_chart_line') }}</p>
        <x-ui.chart type="line" :data="$dataMonthRows" :series="$dataTrafficSeries" x="month" :height="260" :label="__('ui-kit::showcase.ui_chart_line')" />
    </div>
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_chart_area') }}</p>
        <x-ui.chart type="area" :data="$dataMonthRows" :series="$dataTrafficSeries" x="month" :height="260" :label="__('ui-kit::showcase.ui_chart_area')" />
    </div>
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_chart_pie') }}</p>
        <x-ui.chart type="pie" :data="$dataShareRows" :series="$dataShareSeries" x="device" :height="260" :label="__('ui-kit::showcase.ui_chart_pie')" />
    </div>
</div>
</section>
