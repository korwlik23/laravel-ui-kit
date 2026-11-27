<section id="navigation-menu" data-ui-component="navigation-menu" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_navigation_menu') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.navigation-menu>
        <x-ui.navigation-menu-item>
            <x-ui.navigation-menu-trigger name="start">{{ __('ui-kit::showcase.ui_nav_getting_started') }}</x-ui.navigation-menu-trigger>
            <x-ui.navigation-menu-content name="start">
                <x-ui.navigation-menu-link href="#introduction">
                    <span class="block text-sm font-medium">{{ __('ui-kit::showcase.ui_nav_introduction') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ __('ui-kit::showcase.ui_nav_introduction_desc') }}</span>
                </x-ui.navigation-menu-link>
                <x-ui.navigation-menu-link href="#installation">
                    <span class="block text-sm font-medium">{{ __('ui-kit::showcase.ui_nav_installation') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ __('ui-kit::showcase.ui_nav_installation_desc') }}</span>
                </x-ui.navigation-menu-link>
            </x-ui.navigation-menu-content>
        </x-ui.navigation-menu-item>
        <x-ui.navigation-menu-item>
            <x-ui.navigation-menu-trigger name="components">{{ __('ui-kit::showcase.ui_nav_components') }}</x-ui.navigation-menu-trigger>
            <x-ui.navigation-menu-content name="components">
                <x-ui.navigation-menu-link href="#forms" :active="true">
                    <span class="block text-sm font-medium">{{ __('ui-kit::showcase.ui_nav_forms') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ __('ui-kit::showcase.ui_nav_forms_desc') }}</span>
                </x-ui.navigation-menu-link>
                <x-ui.navigation-menu-link href="#overlays">
                    <span class="block text-sm font-medium">{{ __('ui-kit::showcase.ui_nav_overlays') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ __('ui-kit::showcase.ui_nav_overlays_desc') }}</span>
                </x-ui.navigation-menu-link>
            </x-ui.navigation-menu-content>
        </x-ui.navigation-menu-item>
        <x-ui.navigation-menu-item>
            <a href="#documentation" class="inline-flex h-9 items-center rounded-md px-4 text-sm font-medium outline-none hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50">{{ __('ui-kit::showcase.ui_nav_documentation') }}</a>
        </x-ui.navigation-menu-item>
    </x-ui.navigation-menu>
</div>
</section>
