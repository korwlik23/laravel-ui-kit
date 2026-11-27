@props([
    'label' => null,
    'description' => null,
    'error' => null,
    'checked' => false,
    'disabled' => false,
    'required' => false,
    'id' => null,
])

@php
    $radioValue = $attributes->get('value');
    $radioId = $id ?: ($attributes->get('name') && $radioValue ? 'radio-' . $attributes->get('name') . '-' . $radioValue : uniqid('radio-'));
    $descriptionId = $radioId . '-description';
    $errorId = $radioId . '-error';
    $describedBy = $error ? $errorId : ($description ? $descriptionId : null);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $radioId }}" class="inline-flex items-start gap-3 {{ $disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
        <span class="relative mt-0.5 inline-flex size-4 shrink-0">
            <input
                id="{{ $radioId }}"
                type="radio"
                @if($checked) checked @endif
                @if($disabled) disabled @endif
                @if($required) required @endif
                @if($error) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except(['class', 'id'])->merge(['class' => 'peer size-4 shrink-0 appearance-none rounded-full border border-input bg-transparent shadow-xs outline-none transition-shadow checked:border-primary focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 disabled:cursor-not-allowed dark:bg-input/30 dark:aria-invalid:ring-destructive/40']) }}
            >
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 m-auto size-2 rounded-full bg-primary opacity-0 peer-checked:opacity-100"></span>
        </span>
        @if($label || $description)
            <span class="min-w-0">
                @if($label)<span class="block text-sm font-medium leading-none">{{ $label }}@if($required) <span class="text-destructive" aria-hidden="true">*</span>@endif</span>@endif
                @if($description)<span id="{{ $descriptionId }}" class="mt-1 block text-sm text-muted-foreground">{{ $description }}</span>@endif
            </span>
        @endif
    </label>
    @if($error)
        <p id="{{ $errorId }}" role="alert" class="text-sm text-destructive">{{ $error }}</p>
    @endif
</div>
