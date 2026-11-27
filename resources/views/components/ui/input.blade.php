@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'prefix' => null,
    'suffix' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'id' => null,
])

@php
    $name = (string) $attributes->get('name', '');
    $inputId = $id ?: ($name ? 'input-' . $name : uniqid('input-'));
    $hasError = filled($error) || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?: (isset($errors) ? $errors->first($name) : '');
    $hintId = $inputId . '-hint';
    $errorId = $inputId . '-error';
    $describedBy = $hasError ? $errorId : ($hint ? $hintId : null);
    $base = 'h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none transition-[color,box-shadow] placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 md:text-sm dark:bg-input/30 dark:aria-invalid:ring-destructive/40';
    $padding = $prefix && $suffix ? 'px-8' : ($prefix ? 'pl-8 pr-3' : ($suffix ? 'pl-3 pr-8' : 'px-3'));
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium leading-none">
            {{ $label }} @if($required)<span class="ml-0.5 text-destructive" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="relative">
        @if($prefix)<span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground">{{ $prefix }}</span>@endif
        <input id="{{ $inputId }}"
               @if($required) required @endif
               @if($disabled) disabled @endif
               @if($readonly) readonly @endif
               @if($hasError) aria-invalid="true" @endif
               @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except(['class', 'id', 'disabled', 'readonly'])->merge(['class' => $base . ' ' . $padding]) }}>
        @if($suffix)<span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground">{{ $suffix }}</span>@endif
    </div>

    @if($hint && !$hasError)<p id="{{ $hintId }}" class="text-sm text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)
        <p id="{{ $errorId }}" class="flex items-center gap-1 text-sm text-destructive" role="alert">
            <span aria-hidden="true">!</span>{{ $errorMessage }}
        </p>
    @endif
</div>
