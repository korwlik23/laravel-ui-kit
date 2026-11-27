@props(['as' => 'p'])

@php
    $classes = [
        'h1' => 'scroll-m-20 text-4xl font-extrabold tracking-tight text-balance',
        'h2' => 'scroll-m-20 border-b pb-2 text-3xl font-semibold tracking-tight first:mt-0',
        'h3' => 'scroll-m-20 text-2xl font-semibold tracking-tight',
        'h4' => 'scroll-m-20 text-xl font-semibold tracking-tight',
        'p' => 'leading-7 not-first:mt-6',
        'lead' => 'text-xl text-muted-foreground',
        'large' => 'text-lg font-semibold',
        'small' => 'text-sm leading-none font-medium',
        'muted' => 'text-sm text-muted-foreground',
        'blockquote' => 'mt-6 border-l-2 pl-6 italic',
        'inline-code' => 'relative rounded bg-muted px-[0.3rem] py-[0.2rem] font-mono text-sm font-semibold',
        'list' => 'my-6 ml-6 list-disc [&>li]:mt-2',
    ];
    $tags = [
        'h1' => 'h1', 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4',
        'p' => 'p', 'lead' => 'p', 'muted' => 'p',
        'large' => 'div', 'small' => 'small',
        'blockquote' => 'blockquote', 'inline-code' => 'code', 'list' => 'ul',
    ];
    $tag = $tags[$as] ?? 'p';
    $attrs = $attributes->merge(['class' => $classes[$as] ?? $classes['p'], 'data-slot' => 'typography']);
@endphp

@switch($tag)
    @case('h1')<h1 {{ $attrs }}>{{ $slot }}</h1>@break
    @case('h2')<h2 {{ $attrs }}>{{ $slot }}</h2>@break
    @case('h3')<h3 {{ $attrs }}>{{ $slot }}</h3>@break
    @case('h4')<h4 {{ $attrs }}>{{ $slot }}</h4>@break
    @case('small')<small {{ $attrs }}>{{ $slot }}</small>@break
    @case('blockquote')<blockquote {{ $attrs }}>{{ $slot }}</blockquote>@break
    @case('code')<code {{ $attrs }}>{{ $slot }}</code>@break
    @case('ul')<ul {{ $attrs }}>{{ $slot }}</ul>@break
    @case('div')<div {{ $attrs }}>{{ $slot }}</div>@break
    @default<p {{ $attrs }}>{{ $slot }}</p>
@endswitch
