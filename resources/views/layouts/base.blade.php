{{--
    Document shell. Sections: title, html-attributes, body-class, body.
    html-attributes must use the block form (the inline @section(name, value) form escapes quotes):
        @section('html-attributes')data-force-large-text="true"@endsection
    Stacks: head, scripts.
    <html data-force-large-text="true"> keeps large-text mode on regardless of the toggle.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @yield('html-attributes')>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $globalSystemSettings['brand_name'] ?? config('ui-kit.brand.name') ?? config('app.name'))</title>
    @if(config('ui-kit.fonts_url'))
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="{{ config('ui-kit.fonts_url') }}" rel="stylesheet" />
    @endif
    @vite(config('ui-kit.vite'))
    <script>
        // Runs before first paint so the page never flashes the wrong theme or text size.
        (function () {
            var root = document.documentElement;
            var dark = localStorage.getItem('darkMode');
            root.classList.toggle('dark', dark === 'true' || (dark === null && window.matchMedia('(prefers-color-scheme: dark)').matches));
            if (localStorage.getItem('senior-mode') === 'true' && localStorage.getItem('largeTextMode') === null) {
                localStorage.setItem('largeTextMode', 'true'); // pre-kit key used by the SaaS app
            }
            localStorage.removeItem('senior-mode');
            if (root.dataset.forceLargeText === 'true' || localStorage.getItem('largeTextMode') === 'true') {
                root.classList.add('large-text');
            }
        })();
    </script>
    @stack('head')
</head>
<body class="@yield('body-class', 'min-h-screen bg-zinc-50 font-sans text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100')">
    {{-- The app/public shells fill "shell"; a page extending base directly fills "body". --}}
    @hasSection('shell')
        @yield('shell')
    @else
        @yield('body')
    @endif
    <x-page-loader />
    @stack('scripts')
</body>
</html>
