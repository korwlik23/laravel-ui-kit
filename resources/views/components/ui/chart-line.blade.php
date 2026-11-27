@props([
    'plot',
    'yMax' => 1,
    'rows' => [],
    'series' => [],
    'categories' => [],
    'area' => false,
])

@php
    $plotH = $plot['y1'] - $plot['y0'];
    $band = ($plot['x1'] - $plot['x0']) / max(1, count($rows));
    $lines = [];
    foreach ($series as $item) {
        $points = [];
        foreach ($rows as $i => $row) {
            $value = (float) ($row[$item['key']] ?? 0);
            $points[] = [
                'x' => round($plot['x0'] + ($i + 0.5) * $band, 2),
                'y' => round($plot['y1'] - ($value / $yMax) * $plotH, 2),
                'value' => $value,
                'category' => $categories[$i],
            ];
        }
        $path = implode(' ', array_map(
            fn ($point, $k) => ($k === 0 ? 'M' : 'L').$point['x'].' '.$point['y'],
            $points,
            array_keys($points),
        ));
        $first = $points[0];
        $last = $points[count($points) - 1];
        $lines[] = [
            'item' => $item,
            'points' => $points,
            'path' => $path,
            'area' => $path.' L'.$last['x'].' '.$plot['y1'].' L'.$first['x'].' '.$plot['y1'].' Z',
        ];
    }
@endphp

@foreach($lines as $line)
    <g data-slot="chart-line" data-series="{{ $line['item']['key'] }}">
        @if($area)
            <path d="{{ $line['area'] }}" fill-opacity="0.2" style="fill: var(--{{ $line['item']['color'] }})" />
        @endif
        <path d="{{ $line['path'] }}" fill="none" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"
            style="stroke: var(--{{ $line['item']['color'] }})" />
        @foreach($line['points'] as $point)
            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="3.5" stroke-width="2"
                style="fill: var(--{{ $line['item']['color'] }}); stroke: var(--card)">
                <title>{{ __('ui-kit::ui.ui_chart_tooltip', ['x' => $point['category'], 'series' => $line['item']['label'], 'value' => number_format($point['value'])]) }}</title>
            </circle>
        @endforeach
    </g>
@endforeach
