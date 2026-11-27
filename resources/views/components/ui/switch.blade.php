@props([
    'label' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'id' => null,
])

@php
    $switchId = $id ?: ($attributes->get('name') ? 'switch-' . $attributes->get('name') : uniqid('switch-'));
    $descriptionId = $switchId . '-description';
@endphp

<div x-data="{ checked: @js((bool) $checked) }" {{ $attributes->only('class')->merge(['class' => '']) }}>
    <label for="{{ $switchId }}" class="flex items-center justify-between gap-4 {{ $disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
        <span class="min-w-0">
            @if($label)<span class="block text-sm font-medium leading-none">{{ $label }}</span>@endif
            @if($description)<span id="{{ $descriptionId }}" class="mt-1 block text-sm text-muted-foreground">{{ $description }}</span>@endif
        </span>
        <span class="relative inline-flex shrink-0">
            <input
                id="{{ $switchId }}"
                type="checkbox"
                role="switch"
                aria-checked="{{ $checked ? 'true' : 'false' }}"
                x-model="checked"
                x-bind:aria-checked="checked ? 'true' : 'false'"
                @if($description) aria-describedby="{{ $descriptionId }}" @endif
                @if($checked) checked @endif
                @if($disabled) disabled @endif
                {{ $attributes->except(['class', 'id'])->merge(['class' => 'peer sr-only']) }}
            >
            <span aria-hidden="true" class="relative block h-[1.15rem] w-8 rounded-full border border-transparent bg-input shadow-xs transition-all after:absolute after:left-0 after:top-0 after:block after:size-4 after:rounded-full after:bg-background after:transition-transform after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-[calc(100%-2px)] peer-focus-visible:border-ring peer-focus-visible:ring-[3px] peer-focus-visible:ring-ring/50 dark:bg-input/80 dark:after:bg-foreground dark:peer-checked:bg-primary dark:peer-checked:after:bg-primary-foreground"></span>
        </span>
    </label>
</div>
