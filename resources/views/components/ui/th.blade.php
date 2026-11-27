@props(['align' => 'left'])

<th scope="col" data-slot="th" data-ui-component="th" {{ $attributes->merge(['class' => 'h-10 px-2 text-' . $align . ' align-middle font-medium whitespace-nowrap text-foreground']) }}>{{ $slot }}</th>
