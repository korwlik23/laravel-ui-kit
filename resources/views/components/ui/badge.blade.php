@props([
    'variant' => 'default',
    'size' => 'sm',
    'dot' => false,
])

@php
    $variant = match ($variant) {
        'primary' => 'default',
        default => $variant,
    };
    $sizes = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-2.5 py-1 text-sm',
    ];
    $variants = [
        'default' => 'border-transparent bg-primary text-primary-foreground',
        'secondary' => 'border-transparent bg-secondary text-secondary-foreground',
        'destructive' => 'border-transparent bg-destructive text-white dark:bg-destructive/60',
        'outline' => 'text-foreground',
        'success' => 'border-success/20 bg-success/10 text-success',
        'warning' => 'border-warning/20 bg-warning/10 text-warning',
        'info' => 'border-info/20 bg-info/10 text-info',
        // Status family (starter extra): soft tint like success/warning/info. `destructive` stays shadcn's solid badge.
        'danger' => 'border-destructive/20 bg-destructive/10 text-destructive',
    ];
    // Solid variants use the text colour so the dot never disappears into its own background.
    $dotColors = [
        'default' => 'bg-current',
        'secondary' => 'bg-current',
        'destructive' => 'bg-current',
        'outline' => 'bg-current',
        'danger' => 'bg-destructive',
        'success' => 'bg-success',
        'warning' => 'bg-warning',
        'info' => 'bg-info',
    ];
    // App-specific variants (e.g. subscription plans) from config('ui-kit.badge.variants'): name => classes.
    $variants = array_merge($variants, config('ui-kit.badge.variants', []));
    $class = 'inline-flex w-fit shrink-0 items-center justify-center gap-1 whitespace-nowrap rounded-md border font-medium ' . ($sizes[$size] ?? $sizes['sm']) . ' ' . ($variants[$variant] ?? $variants['default']);
@endphp

<span data-slot="badge" {{ $attributes->merge(['class' => $class]) }}>
    @if($dot)<span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dotColors[$variant] ?? $dotColors['default'] }}" aria-hidden="true"></span>@endif
    {{ $slot }}
</span>
