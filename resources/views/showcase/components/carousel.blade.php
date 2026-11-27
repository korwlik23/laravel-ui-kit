<section id="carousel" data-ui-component="carousel" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_carousel') }}</h2>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_horizontal') }}</p>
        <x-ui.carousel>
            @foreach([1, 2, 3] as $number)
                <x-ui.carousel-item>
                    <div class="flex h-40 items-center justify-center rounded-xl border bg-muted text-3xl font-semibold">{{ __('ui-kit::showcase.ui_demo_slide', ['number' => $number]) }}</div>
                </x-ui.carousel-item>
            @endforeach
        </x-ui.carousel>
    </div>
    <div class="{{ $panelClass }}">
        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">{{ __('ui-kit::showcase.ui_vertical') }}</p>
        <x-ui.carousel orientation="vertical" height="10rem">
            @foreach([1, 2, 3] as $number)
                <x-ui.carousel-item>
                    <div class="flex h-40 items-center justify-center rounded-xl border bg-muted text-3xl font-semibold">{{ __('ui-kit::showcase.ui_demo_slide', ['number' => $number]) }}</div>
                </x-ui.carousel-item>
            @endforeach
        </x-ui.carousel>
    </div>
</div>
</section>
