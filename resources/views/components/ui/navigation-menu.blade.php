@once
<script>
    window.uiNavigationMenu = function () {
        return {
            current: null,
            open(name) { this.current = name; },
            close() {
                const name = this.current;
                const inside = document.activeElement?.closest?.('[data-navigation-content]');
                this.current = null;
                if (inside && name) this.$root.querySelector(`[data-navigation-trigger="${name}"]`)?.focus();
            },
        };
    };
</script>
@endonce

<nav data-slot="navigation-menu" aria-label="{{ __('ui-kit::ui.ui_nav_main') }}" x-data="uiNavigationMenu()"
     x-on:keydown.escape.window="close()" x-on:click.outside="close()"
     {{ $attributes->merge(['class' => 'relative flex max-w-max items-center']) }}>
    <ul class="flex flex-wrap list-none items-center justify-center gap-1">
        {{ $slot }}
    </ul>
</nav>
