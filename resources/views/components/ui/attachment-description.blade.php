<p data-slot="attachment-description"
   {{ $attributes->class([
       'truncate text-xs text-muted-foreground',
       'group-data-[state=error]/attachment:text-destructive',
   ]) }}>{{ $slot }}</p>
