@props([
    'orientation' => 'vertical',
    'invalid' => false,
])

<div role="group"
     data-slot="field"
     data-orientation="{{ $orientation === 'horizontal' ? 'horizontal' : 'vertical' }}"
     @if($invalid) data-invalid="true" @endif
     {{ $attributes->merge(['class' => 'group/field flex w-full gap-3 data-[invalid=true]:text-destructive ' . ($orientation === 'horizontal' ? 'flex-row items-center [&>[data-slot=field-label]]:flex-auto' : 'flex-col')]) }}>
    {{ $slot }}
</div>
