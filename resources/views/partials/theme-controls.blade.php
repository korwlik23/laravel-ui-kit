{{-- Large-text and dark-mode toggles (window.toggleLargeText / toggleDarkMode from ui-kit.js). --}}
@if($largeText ?? true)
    <button type="button" onclick="toggleLargeText()" id="large-text-toggle" aria-pressed="false"
        class="rounded-md px-2.5 py-2 text-sm font-bold outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50"
        title="{{ __('ui-kit::ui.large_text_mode') }}" aria-label="{{ __('ui-kit::ui.large_text_mode') }}">
        Aa
    </button>
@endif
<button type="button" onclick="toggleDarkMode()"
    class="rounded-md p-2 text-muted-foreground outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50"
    title="{{ __('ui-kit::ui.toggle_mode') }}" aria-label="{{ __('ui-kit::ui.toggle_mode') }}">
    <x-icon name="sun" class="hidden h-5 w-5 dark:block" />
    <x-icon path="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" class="h-5 w-5 dark:hidden" />
</button>
