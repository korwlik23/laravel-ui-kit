@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'placeholder' => null,
    'size' => 'default',
])

@php
    $name = (string) $attributes->get('name', '');
    $selectId = $id ?: ($name ? 'native-select-' . $name : uniqid('native-select-'));
    $hasError = filled($error) || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?: (isset($errors) ? $errors->first($name) : '');
    $hintId = $selectId . '-hint';
    $errorId = $selectId . '-error';
    $describedBy = $hasError ? $errorId : ($hint ? $hintId : null);
    $sizes = [
        'sm' => 'h-8 text-xs',
        'default' => 'h-9 text-sm',
        'lg' => 'h-10 text-base',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['default'];
@endphp

<div data-slot="native-select-wrapper" {{ $attributes->only('class')->merge(['class' => 'w-full space-y-1.5']) }}>
    @if($label)
        <label for="{{ $selectId }}" class="block text-sm leading-snug font-medium select-none">
            {{ $label }}@if($required)<span class="ml-0.5 text-destructive" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="relative w-full">
        <select id="{{ $selectId }}"
                data-slot="native-select"
                @if($required) required @endif
                @if($disabled) disabled @endif
                @if($hasError) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except(['class', 'id', 'disabled'])->merge(['class' => 'w-full min-w-0 appearance-none rounded-md border border-input bg-transparent py-2 pr-9 pl-3 shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-[3px] aria-invalid:ring-destructive/20 dark:bg-input/30 dark:aria-invalid:ring-destructive/40 disabled:cursor-not-allowed disabled:opacity-50 ' . $sizeClass]) }}>
            @if($placeholder)<option value="">{{ $placeholder }}</option>@endif
            {{ $slot }}
        </select>
        <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 opacity-50 select-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </div>

    @if($hint && ! $hasError)<p id="{{ $hintId }}" class="text-xs text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)<p id="{{ $errorId }}" role="alert" class="text-xs text-destructive">{{ $errorMessage }}</p>@endif
</div>
