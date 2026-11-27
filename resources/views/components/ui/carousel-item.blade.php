@props([])

<div data-slot="carousel-item" role="group" aria-roledescription="{{ __('ui-kit::ui.ui_slide_roledescription') }}"
    {{ $attributes->merge(['class' => 'min-w-0 shrink-0 basis-full snap-start']) }}>
    {{ $slot }}
</div>
