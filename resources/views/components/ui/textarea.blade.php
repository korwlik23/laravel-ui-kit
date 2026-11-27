@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'rows' => 3,
    'id' => null,
])

@php
    $name = (string) $attributes->get('name', '');
    $textareaId = $id ?: ($name ? 'textarea-' . $name : uniqid('textarea-'));
    $hasError = filled($error) || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?: (isset($errors) ? $errors->first($name) : '');
    $hintId = $textareaId . '-hint';
    $errorId = $textareaId . '-error';
    $describedBy = $hasError ? $errorId : ($hint ? $hintId : null);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $textareaId }}" class="block text-sm font-medium leading-none">
            {{ $label }} @if($required)<span class="ml-0.5 text-destructive" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <textarea id="{{ $textareaId }}" rows="{{ $rows }}"
              @if($required) required @endif
              @if($disabled) disabled @endif
              @if($hasError) aria-invalid="true" @endif
              @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
              {{ $attributes->except(['class', 'id', 'rows', 'disabled'])->merge(['class' => 'flex min-h-16 w-full resize-y rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none transition-[color,box-shadow] placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 md:text-sm dark:bg-input/30 dark:aria-invalid:ring-destructive/40']) }}>{{ $slot }}</textarea>
    @if($hint && !$hasError)<p id="{{ $hintId }}" class="text-sm text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)<p id="{{ $errorId }}" class="text-sm text-destructive" role="alert">{{ $errorMessage }}</p>@endif
</div>
