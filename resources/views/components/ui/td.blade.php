@props([
    'align' => 'left',
    'label' => null,
])

<td data-slot="td" data-ui-component="td" @if($label) data-label="{{ $label }}" @endif {{ $attributes->merge(['class' => 'p-2 align-middle whitespace-nowrap text-' . $align]) }}>{{ $slot }}</td>
