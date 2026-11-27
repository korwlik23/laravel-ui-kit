<p data-slot="attachment-title"
   {{ $attributes->class([
       'truncate text-sm font-medium',
       'group-data-[state=uploading]/attachment:animate-pulse group-data-[state=processing]/attachment:animate-pulse motion-reduce:animate-none',
   ]) }}>{{ $slot }}</p>
