<div
    role="tablist"
    aria-orientation="horizontal"
    data-slot="tabs-list"
    {{ $attributes->merge(['class' => 'inline-flex h-9 w-fit items-center justify-center rounded-lg bg-muted p-[3px] text-muted-foreground']) }}
>
    {{ $slot }}
</div>
