<span data-slot="trace-title"
      {{ $attributes->class([
          'min-w-0 truncate font-medium',
          'group-data-[status=running]/trace-line:animate-pulse group-data-[status=running]/trace-line:motion-reduce:animate-none',
      ]) }}>{{ $slot }}</span>
