@props([
    'plot',
    'ticks' => [],
    'yMax' => 1,
    'categories' => [],
    'height' => 300,
])

@php
    $plotH = $plot['y1'] - $plot['y0'];
    $band = ($plot['x1'] - $plot['x0']) / max(1, count($categories));
    $format = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
@endphp

<g data-slot="chart-axes" aria-hidden="true">
    @foreach($ticks as $tick)
        @php $y = round($plot['y1'] - ($tick / $yMax) * $plotH, 2); @endphp
        <line x1="{{ $plot['x0'] }}" x2="{{ $plot['x1'] }}" y1="{{ $y }}" y2="{{ $y }}" class="stroke-border" stroke-dasharray="3 3" />
        <text x="{{ $plot['x0'] - 8 }}" y="{{ round($y + 4, 2) }}" text-anchor="end" class="fill-muted-foreground">{{ $format($tick) }}</text>
    @endforeach
    @foreach($categories as $i => $category)
        <text x="{{ round($plot['x0'] + ($i + 0.5) * $band, 2) }}" y="{{ $height - 8 }}" text-anchor="middle" class="fill-muted-foreground">{{ $category }}</text>
    @endforeach
</g>
