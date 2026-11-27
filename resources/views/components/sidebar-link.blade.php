@props(['href', 'active' => false, 'icon' => null, 'iconPath' => null])

<a href="{{ $href }}" data-slot="sidebar-link" {{ $attributes->merge(['class' => 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium outline-none transition-colors focus-visible:ring-[3px] focus-visible:ring-ring/50 ' . ($active ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground')]) }}>
    @if($icon || $iconPath)
        <x-icon :name="$icon" :path="$iconPath" class="h-4 w-4 shrink-0" />
    @else
        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $active ? 'bg-accent-foreground' : 'bg-muted-foreground/50' }}"></span>
    @endif
    <span class="min-w-0 flex-1 truncate">{{ $slot }}</span>
</a>
