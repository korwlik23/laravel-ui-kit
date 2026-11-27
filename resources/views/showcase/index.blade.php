@extends('ui-kit::layouts.base')

@section('title', __('ui-kit::showcase.ui_showcase_title'))

@section('body')
@php
    // One demo file per component: resources/views/ui-components/components/<component>.blade.php
    // Grouped the way the shadcn/ui docs group them. Starter-only components are kept in their own group.
    $categories = [
        'forms' => ['button', 'button-group', 'input', 'input-group', 'input-otp', 'textarea', 'label', 'field', 'select', 'native-select', 'combobox', 'checkbox', 'radio', 'switch', 'slider', 'toggle', 'toggle-group', 'calendar', 'date-picker'],
        'overlays' => ['dialog', 'alert-dialog', 'sheet', 'drawer', 'popover', 'hover-card', 'tooltip', 'dropdown-menu', 'context-menu', 'menubar', 'navigation-menu', 'command'],
        'feedback' => ['alert', 'toast', 'badge', 'progress', 'skeleton', 'spinner', 'empty'],
        'layout' => ['card', 'separator', 'aspect-ratio', 'scroll-area', 'resizable', 'accordion', 'collapsible', 'tabs', 'table', 'data-table', 'pagination', 'breadcrumb', 'carousel', 'chart', 'avatar', 'kbd', 'item', 'typography'],
        'ai' => ['attachment', 'bubble', 'message', 'message-scroller', 'marker', 'questionnaire', 'trace', 'code-block', 'direction'],
        'starter' => ['page-header', 'stat-card', 'notification', 'file-upload'],
    ];
    $panelClass = 'rounded-xl border bg-card p-5 text-card-foreground shadow-sm sm:p-6';
    $sectionClass = 'scroll-mt-8';
@endphp

<main class="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">
        <header class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ __('ui-kit::showcase.ui_showcase_title') }}</h1>
                <p class="mt-2 max-w-3xl text-sm text-muted-foreground">{{ __('ui-kit::showcase.ui_showcase_intro') }}</p>
            </div>
            <x-ui.button href="{{ url('/') }}" variant="outline">{{ __('ui-kit::showcase.ui_back_to_app') }}</x-ui.button>
        </header>

        <nav aria-label="{{ __('ui-kit::showcase.ui_showcase_navigation') }}" class="{{ $panelClass }} mb-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category => $components)
                <div>
                    <p class="mb-2 text-sm font-semibold">{{ __('ui-kit::showcase.ui_category_' . $category) }}</p>
                    <ul class="flex flex-wrap gap-1.5">
                        @foreach($components as $component)
                            <li><a href="#{{ $component }}" class="inline-flex h-7 items-center rounded-md bg-secondary px-2.5 text-xs font-medium text-secondary-foreground transition-colors hover:bg-secondary/80 focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">{{ \Illuminate\Support\Str::headline($component) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="space-y-20">
            @foreach($categories as $category => $components)
                <div id="category-{{ $category }}" class="scroll-mt-8 space-y-14">
                    <p class="border-b pb-2 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_category_' . $category) }}</p>
                    @foreach($components as $component)
                        @include('ui-kit::showcase.components.' . $component)
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
