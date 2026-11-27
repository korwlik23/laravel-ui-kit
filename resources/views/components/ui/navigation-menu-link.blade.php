@props(['href' => '#', 'active' => false])

<a href="{{ $href }}" data-slot="navigation-menu-link" @if($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => 'block select-none space-y-1 rounded-md p-3 text-sm leading-none outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 ' . ($active ? 'bg-accent text-accent-foreground' : '')]) }}>
    {{ $slot }}
</a>
