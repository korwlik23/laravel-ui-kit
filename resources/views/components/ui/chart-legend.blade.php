@props(['items' => []])

@if(count($items))
    <ul data-slot="chart-legend" class="mt-3 flex flex-wrap justify-center gap-x-4 gap-y-2 text-sm text-muted-foreground">
        @foreach($items as $item)
            <li class="inline-flex items-center gap-1.5">
                <span class="size-2.5 shrink-0 rounded-sm" aria-hidden="true" style="background: var(--{{ $item['color'] }})"></span>
                {{ $item['label'] }}
            </li>
        @endforeach
    </ul>
@endif
