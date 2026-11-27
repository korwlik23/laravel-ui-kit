{{--
    Public (guest) shell: top nav + body + footer.
    Sections: title, meta_description, nav-actions (buttons after the theme toggle), body, footer.
--}}
@extends('ui-kit::layouts.base')

@section('body-class', 'bg-white font-sans text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100')

@push('head')
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @endif
@endpush

@section('shell')
    <nav class="sticky top-0 z-50 border-b border-border bg-background">
        <div class="mx-auto flex min-h-16 max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ url('/') }}" class="min-w-0">
                @include('ui-kit::partials.brand')
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
                @include('ui-kit::partials.locale-switcher', ['id' => 'public'])
                @include('ui-kit::partials.theme-controls', ['largeText' => false])
                @yield('nav-actions')
            </div>
        </div>
    </nav>

    @yield('body')

    @yield('footer')
@endsection
