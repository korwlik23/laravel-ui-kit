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
    $checkboxId = $id ?: ($attributes->get('name') ? 'checkbox-' . $attributes->get('name') : uniqid('checkbox-'));
    $descriptionId = $checkboxId . '-description';
    $errorId = $checkboxId . '-error';
    $describedBy = $error ? $errorId : ($description ? $descriptionId : null);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $checkboxId }}" class="inline-flex items-start gap-3 {{ $disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
        <span class="relative mt-0.5 inline-flex size-4 shrink-0">
            <input
                id="{{ $checkboxId }}"
                type="checkbox"
                @if($checked) checked @endif
                @if($disabled) disabled @endif
                @if($required) required @endif
                @if($error) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except(['class', 'id'])->merge(['class' => 'peer size-4 shrink-0 appearance-none rounded-[4px] border border-input bg-transparent shadow-xs outline-none transition-shadow checked:border-primary checked:bg-primary focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 disabled:cursor-not-allowed dark:bg-input/30 dark:checked:bg-primary dark:aria-invalid:ring-destructive/40']) }}
            >
            <svg class="pointer-events-none absolute inset-0 m-auto size-3.5 text-primary-foreground opacity-0 peer-checked:opacity-100" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
            </svg>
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
