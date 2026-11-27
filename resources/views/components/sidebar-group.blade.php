@props(['id', 'label', 'icon' => 'management', 'iconPath' => null, 'active' => false])

<div class="pt-4" data-slot="sidebar-group" data-sidebar-group="{{ $id }}" data-active="{{ $active ? '1' : '0' }}">
    <button type="button" data-slot="sidebar-group-trigger" data-group-toggle aria-expanded="{{ $active ? 'true' : 'false' }}" aria-controls="sidebar-group-{{ $id }}"
        class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50 {{ $active ? 'text-foreground' : 'text-muted-foreground' }}">
        <x-icon :name="$icon" :path="$iconPath" class="h-4 w-4 shrink-0" />
        <span class="min-w-0 flex-1 truncate text-left">{{ $label }}</span>
        <x-icon name="chevron" data-chevron class="h-3.5 w-3.5 shrink-0 text-muted-foreground transition-transform duration-200 motion-reduce:transition-none" />
    </button>
    <div id="sidebar-group-{{ $id }}" data-group-panel class="grid transition-[grid-template-rows] duration-200 ease-out motion-reduce:transition-none" style="grid-template-rows: 0fr">
        <div class="overflow-hidden">
            <div class="ml-[1.15rem] mt-1 space-y-0.5 border-l border-border pl-3">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
