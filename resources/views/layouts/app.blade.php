{{--
    Authenticated app shell: sidebar + top bar + content.

    The app's layouts/app.blade.php extends this and fills:
      sidebar-nav      (required) links — <x-sidebar-link>, <x-sidebar-group>
      sidebar-footer   user card / plan badge under the nav
      sidebar-brand    replaces the default logo + name
      topbar-actions   extra buttons before the built-in locale / theme / logout controls
      banners          content above the flash messages (e.g. billing warnings)
    Pages fill: content, page-title, title.
--}}
@extends('ui-kit::layouts.base')

@section('shell')
<div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden" aria-hidden="true"></div>

<div class="min-h-screen lg:flex">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-border bg-card text-card-foreground transition-transform motion-reduce:transition-none lg:static lg:translate-x-0">
        <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-border px-6">
            @hasSection('sidebar-brand')
                @yield('sidebar-brand')
            @else
                <a href="{{ url(config('ui-kit.brand.home_url', '/')) }}" class="min-w-0">
                    @include('ui-kit::partials.brand')
                </a>
            @endif
            <button type="button" onclick="toggleSidebar()" class="rounded-md p-1.5 text-muted-foreground hover:bg-accent hover:text-accent-foreground lg:hidden" aria-label="{{ __('ui-kit::ui.ui_close') }}">
                <x-icon path="M6 18L18 6M6 6l12 12" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="{{ __('ui-kit::ui.ui_nav_main') }}">
            @yield('sidebar-nav')
        </nav>

        @hasSection('sidebar-footer')
            <div class="shrink-0 border-t border-border p-3">
                @yield('sidebar-footer')
            </div>
        @endif
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-2 border-b border-border bg-background/90 px-3 backdrop-blur lg:px-6">
            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <button type="button" onclick="toggleSidebar()" class="shrink-0 rounded-md p-2 hover:bg-accent hover:text-accent-foreground lg:hidden" aria-label="{{ __('ui-kit::ui.toggle_navigation') }}" aria-controls="sidebar">
                    <x-icon path="M4 6h16M4 12h16M4 18h16" class="h-5 w-5" />
                </button>
                <h1 class="truncate text-base font-semibold sm:text-lg">@yield('page-title', config('app.name'))</h1>
            </div>

            <div class="flex shrink-0 items-center gap-0.5 sm:gap-2">
                @yield('topbar-actions')
                @include('ui-kit::partials.locale-switcher')
                @include('ui-kit::partials.theme-controls')
                @if(config('ui-kit.logout_url'))
                    @auth
                        <form method="POST" action="{{ url(config('ui-kit.logout_url')) }}">
                            @csrf
                            <button type="submit" class="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-accent-foreground" aria-label="{{ __('ui-kit::ui.logout') }}" title="{{ __('ui-kit::ui.logout') }}">
                                <x-icon name="logout" class="h-5 w-5" />
                            </button>
                        </form>
                    @endauth
                @endif
            </div>
        </header>

        <main class="p-4 lg:p-6">
            @yield('banners')
            @include('ui-kit::partials.flash')
            @yield('content')
        </main>
    </div>
</div>
@endsection
