<div x-ref="content"
     data-slot="message-scroller-content"
     role="log"
     aria-live="polite"
     aria-relevant="additions"
     {{ $attributes->class(['flex flex-col gap-4 p-4']) }}>
    {{ $slot }}
</div>
