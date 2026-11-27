<div data-slot="message-content"
     {{ $attributes->class([
         'flex min-w-0 max-w-[85%] flex-col items-start gap-1',
         'group-data-[align=end]/message:items-end',
     ]) }}>
    {{ $slot }}
</div>
