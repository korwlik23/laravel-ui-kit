@props([
    'rows' => [],
    'series' => [],
    'colors' => [],
    'categories' => [],
    'width' => 300,
    'height' => 300,
])

@php
    $key = $series[0]['key'];
    $seriesLabel = $series[0]['label'];
    $values = array_map(fn ($row) => max(0.0, (float) ($row[$key] ?? 0)), $rows);
    $total = array_sum($values) ?: 1.0;
    $cx = $width / 2;
    $cy = $height / 2;
    $r = $height / 2 - 6;
    $slices = [];
    $angle = -M_PI / 2;
    foreach ($values as $i => $value) {
        if ($value <= 0) {
            continue;
        }
        $sweep = $value / $total * 2 * M_PI;
        $end = $angle + $sweep;
        $x0 = $cx + $r * cos($angle);
        $y0 = $cy + $r * sin($angle);
        $x1 = $cx + $r * cos($end);
        $y1 = $cy + $r * sin($end);
        $slices[] = [
            'd' => sprintf('M%.2f %.2f L%.2f %.2f A%.2f %.2f 0 %d 1 %.2f %.2f Z', $cx, $cy, $x0, $y0, $r, $r, $sweep > M_PI ? 1 : 0, $x1, $y1),
            'full' => $sweep >= 2 * M_PI - 1e-6,
            'color' => $colors[$i],
            'label' => $categories[$i],
            'value' => $value,
            'percent' => round($value / $total * 100, 1),
        ];
        $angle = $end;
    }
@endphp

<g data-slot="chart-pie">
    @foreach($slices as $slice)
        @php
            $tooltip = __('ui-kit::ui.ui_chart_tooltip', ['x' => $slice['label'], 'series' => $seriesLabel, 'value' => number_format($slice['value'])]).' ('.$slice['percent'].'%)';
        @endphp
        @if($slice['full'])
            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ round($r, 2) }}" style="fill: var(--{{ $slice['color'] }}); stroke: var(--card)" stroke-width="2">
                <title>{{ $tooltip }}</title>
            </circle>
        @else
            <path d="{{ $slice['d'] }}" style="fill: var(--{{ $slice['color'] }}); stroke: var(--card)" stroke-width="2">
                <title>{{ $tooltip }}</title>
            </path>
        @endif
    @endforeach
</g>
