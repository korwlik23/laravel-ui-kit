@props([
    'code' => '',
    'filename' => null,
    'language' => null,
    'lineNumbers' => false,
    'wrap' => false,
])

@php
    $lines = preg_split('/\r\n|\r|\n/', rtrim((string) $code, "\r\n")) ?: [];
    $copyLabel = __('ui-kit::ui.copy');
    $copiedLabel = __('ui-kit::ui.copied');
@endphp

<figure data-slot="code-block"
        x-data="{
            text: @js($code),
            copyLabel: @js($copyLabel),
            copiedLabel: @js($copiedLabel),
            copied: false,
            timer: null,
            async copy() {
                try {
                    await navigator.clipboard.writeText(this.text);
                    this.copied = true;
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => { this.copied = false; }, 2000);
                } catch (error) {
                    this.copied = false;
                }
            },
        }"
        {{ $attributes->class(['m-0 overflow-hidden rounded-xl border bg-muted/40 text-sm text-foreground']) }}>
    <span class="sr-only" role="status" aria-live="polite" x-text="copied ? copiedLabel : ''"></span>
    <x-ui.code-block-header :filename="$filename" :language="$language" />
    <x-ui.code-block-content :lines="$lines" :line-numbers="$lineNumbers" :wrap="$wrap" />
</figure>
