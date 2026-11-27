@props(['align' => 'start'])

<div data-slot="message"
     data-align="{{ $align }}"
     {{ $attributes->class([
         'group/message flex w-full min-w-0 items-end gap-2',
         $align === 'end' ? 'flex-row-reverse' : 'flex-row',
     ]) }}>
    {{ $slot }}
</div>
