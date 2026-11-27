@props([
    'variant' => null,
    'from' => null,
    'align' => null,
])

@php
    $variant = $variant ?? match ($from) {
        'user' => 'default',
        'assistant' => 'muted',
        default => 'secondary',
    };
    $align = $align ?? ($from === 'user' ? 'end' : 'start');
    $surfaces = [
        'default' => 'bg-primary text-primary-foreground',
        'secondary' => 'bg-secondary text-secondary-foreground',
        'muted' => 'bg-muted text-foreground',
        'tinted' => 'bg-primary/10 text-foreground',
        'outline' => 'border bg-background text-foreground',
        'ghost' => 'text-foreground',
        'destructive' => 'border border-destructive/30 bg-destructive/10 text-destructive',
    ];
    $isGhost = $variant === 'ghost';
    $tail = $align === 'end' ? 'rounded-ee-sm' : 'rounded-es-sm';
@endphp

<div data-slot="bubble"
     data-variant="{{ $variant }}"
     data-align="{{ $align }}"
     {{ $attributes->class(['flex w-full', $align === 'end' ? 'justify-end' : 'justify-start']) }}>
    <div class="{{ $isGhost ? 'w-full py-1' : 'max-w-[80%] rounded-2xl px-4 py-2.5 ' . $tail }} text-sm leading-relaxed break-words {{ $surfaces[$variant] ?? $surfaces['default'] }}">
        {{ $slot }}
    </div>
</div>
