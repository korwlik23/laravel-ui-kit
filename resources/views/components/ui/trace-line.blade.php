@props(['status' => null])

<span data-slot="trace-line"
      data-status="{{ $status ?? 'done' }}"
      {{ $attributes->class([
          'group/trace-line flex min-w-0 items-center gap-2 rounded-md px-2 py-1.5 text-sm',
          'text-muted-foreground' => $status === 'pending',
          'text-destructive' => $status === 'error',
          'text-foreground' => $status !== 'pending' && $status !== 'error',
      ]) }}>{{ $slot }}</span>
