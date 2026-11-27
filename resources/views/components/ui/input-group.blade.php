<div role="group"
     data-slot="input-group"
     {{ $attributes->merge(['class' => 'group/input-group relative flex h-9 w-full min-w-0 items-center rounded-md border border-input bg-transparent text-sm shadow-xs transition-[color,box-shadow] outline-none dark:bg-input/30 has-[[data-slot=input-group-control]:focus-visible]:border-ring has-[[data-slot=input-group-control]:focus-visible]:ring-[3px] has-[[data-slot=input-group-control]:focus-visible]:ring-ring/50 has-[[aria-invalid=true]]:border-destructive has-[[aria-invalid=true]]:ring-[3px] has-[[aria-invalid=true]]:ring-destructive/20 dark:has-[[aria-invalid=true]]:ring-destructive/40 has-[[data-slot=input-group-control]:disabled]:opacity-50']) }}>
    {{ $slot }}
</div>
