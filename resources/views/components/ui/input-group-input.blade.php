@props(['type' => 'text'])

<input type="{{ $type }}"
       data-slot="input-group-control"
       {{ $attributes->merge(['class' => 'flex h-full min-w-0 flex-1 rounded-none border-0 bg-transparent px-3 py-1 text-sm shadow-none outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed']) }}>
