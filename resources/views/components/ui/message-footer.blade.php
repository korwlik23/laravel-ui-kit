<div data-slot="message-footer"
     {{ $attributes->class([
         'flex w-full items-center justify-start gap-1',
         'group-data-[align=end]/message:justify-end',
     ]) }}>
    {{ $slot }}
</div>
