@props([
    'lines' => [],
    'lineNumbers' => false,
    'wrap' => false,
])

<pre data-slot="code-block-content" dir="ltr" tabindex="0" class="max-h-96 overflow-auto p-4 font-mono text-xs leading-5 outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"><code>@foreach($lines as $number => $line)<span class="block min-h-5 {{ $wrap ? 'whitespace-pre-wrap break-words' : 'whitespace-pre' }}">@if($lineNumbers)<span aria-hidden="true" class="me-4 inline-block w-6 select-none text-end text-muted-foreground">{{ $number + 1 }}</span>@endif{{ $line }}</span>@endforeach</code></pre>
