@props([
    'type' => 'bar',
    'data' => [],
    'series' => [],
    'x' => 'name',
    'height' => 300,
    'label' => null,
])

@php
    $type = in_array($type, ['bar', 'line', 'area', 'pie'], true) ? $type : 'bar';
    $pie = $type === 'pie';
    $rows = array_values($data);
    $palette = ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'];

    $seriesList = [];
    foreach ($series ?: [['key' => 'value', 'label' => __('ui-kit::ui.value')]] as $i => $item) {
        $color = $item['color'] ?? '';
        $seriesList[] = [
            'key' => $item['key'] ?? '',
            'label' => $item['label'] ?? ($item['key'] ?? ''),
            'color' => in_array($color, $palette, true) ? $color : $palette[$i % 5],
        ];
    }

    // Geometry is in SVG user units; the viewBox scales the drawing to the container width.
    $H = max(160, (int) $height);
    $W = $pie ? $H : 600;
    $plot = $pie
        ? ['x0' => 0, 'x1' => $W, 'y0' => 0, 'y1' => $H]
        : ['x0' => 44, 'x1' => $W - 12, 'y0' => 12, 'y1' => $H - 28];

    $categories = array_map(fn ($row) => (string) ($row[$x] ?? ''), $rows);
    $sliceColors = array_map(fn ($i) => $palette[$i % 5], array_keys($rows));

    // "Nice" y scale: roughly four intervals of 1, 2, 5 or 10 times a power of ten.
    $max = 0.0;
    foreach ($rows as $row) {
        foreach ($seriesList as $item) {
            $max = max($max, (float) ($row[$item['key']] ?? 0));
        }
    }
    $step = 1.0;
    $tickCount = 1;
    $yMax = 1.0;
    if (! $pie && $max > 0) {
        $raw = $max / 4;
        $magnitude = 10 ** floor(log10($raw));
        $norm = $raw / $magnitude;
        $step = ($norm <= 1 ? 1 : ($norm <= 2 ? 2 : ($norm <= 5 ? 5 : 10))) * $magnitude;
        $tickCount = (int) ceil($max / $step);
        $yMax = $tickCount * $step;
    }
    $ticks = $pie ? [] : array_map(fn ($k) => $k * $step, range(0, $tickCount));

    $legend = $pie
        ? array_map(fn ($category, $i) => ['label' => $category, 'color' => $sliceColors[$i]], $categories, array_keys($categories))
        : $seriesList;
    $caption = $label ?? __('ui-kit::ui.ui_chart_data');
@endphp

@if(count($rows) === 0)
    <p {{ $attributes->merge(['class' => 'py-10 text-center text-sm text-muted-foreground']) }}>{{ __('ui-kit::ui.no_data') }}</p>
@else
    <div data-slot="chart" data-type="{{ $type }}" {{ $attributes->merge(['class' => 'w-full']) }}>
        <svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="{{ $label ?? __('ui-kit::ui.ui_chart') }}"
            class="h-auto w-full overflow-visible text-xs">
            @if($pie)
                <x-ui.chart-pie :rows="$rows" :series="$seriesList" :colors="$sliceColors" :categories="$categories" :width="$W" :height="$H" />
            @else
                <x-ui.chart-axes :plot="$plot" :ticks="$ticks" :y-max="$yMax" :categories="$categories" :height="$H" />
                @if($type === 'bar')
                    <x-ui.chart-bar :plot="$plot" :y-max="$yMax" :rows="$rows" :series="$seriesList" :categories="$categories" />
                @else
                    <x-ui.chart-line :plot="$plot" :y-max="$yMax" :rows="$rows" :series="$seriesList" :categories="$categories" :area="$type === 'area'" />
                @endif
            @endif
        </svg>

        <x-ui.chart-legend :items="$legend" />
        <x-ui.chart-table :caption="$caption" :x-header="__('ui-kit::ui.ui_chart_category')" :categories="$categories" :rows="$rows" :series="$seriesList" />
    </div>
@endif
