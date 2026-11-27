<li data-slot="navigation-menu-item" x-on:mouseleave="close()" {{ $attributes->merge(['class' => 'relative']) }}>
    {{ $slot }}
</li>
