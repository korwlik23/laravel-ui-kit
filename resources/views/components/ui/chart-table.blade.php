@props([
    'caption' => '',
    'xHeader' => '',
    'categories' => [],
    'rows' => [],
    'series' => [],
])

<table data-slot="chart-table" class="sr-only">
    <caption>{{ $caption }}</caption>
    <thead>
        <tr>
            <th scope="col">{{ $xHeader }}</th>
            @foreach($series as $item)
                <th scope="col">{{ $item['label'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $row)
            <tr>
                <th scope="row">{{ $categories[$i] }}</th>
                @foreach($series as $item)
                    <td>{{ $row[$item['key']] ?? '' }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
