@props(['required' => false])

<label data-slot="field-label"
       {{ $attributes->merge(['class' => 'flex w-fit items-center gap-2 text-sm leading-snug font-medium select-none group-data-[invalid=true]/field:text-destructive']) }}>
    {{ $slot }}
    @if($required)<span class="text-destructive" aria-hidden="true">*</span>@endif
</label>
