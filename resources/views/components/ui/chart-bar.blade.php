@props([
    'plot',
    'yMax' => 1,
    'rows' => [],
    'series' => [],
    'categories' => [],
])

@php
    $plotH = $plot['y1'] - $plot['y0'];
    $band = ($plot['x1'] - $plot['x0']) / max(1, count($rows));
    $group = $band * 0.72;
    $barW = $group / max(1, count($series));
@endphp

<g data-slot="chart-bars">
    @foreach($rows as $i => $row)
        @foreach($series as $j => $item)
            @php
                $value = (float) ($row[$item['key']] ?? 0);
                $height = $value / $yMax * $plotH;
                $barX = $plot['x0'] + $i * $band + ($band - $group) / 2 + $j * $barW + 2;
            @endphp
            <rect x="{{ round($barX, 2) }}" y="{{ round($plot['y1'] - $height, 2) }}"
                width="{{ round(max($barW - 4, 1), 2) }}" height="{{ round($height, 2) }}" rx="3"
                style="fill: var(--{{ $item['color'] }})">
                <title>{{ __('ui-kit::ui.ui_chart_tooltip', ['x' => $categories[$i], 'series' => $item['label'], 'value' => number_format($value)]) }}</title>
            </rect>
        @endforeach
    @endforeach
</g>
