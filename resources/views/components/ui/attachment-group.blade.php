@props(['label' => null])

<div role="group"
     tabindex="0"
     data-slot="attachment-group"
     @if($label) aria-label="{{ $label }}" @endif
     {{ $attributes->class([
         'flex snap-x snap-mandatory items-stretch gap-2 overflow-x-auto rounded-md pb-1 outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50',
         '[&>*]:w-60 [&>*]:shrink-0 [&>*]:snap-start',
     ]) }}>
    {{ $slot }}
</div>
