@props(['errors' => []])

@php
    $messages = collect($errors)
        ->map(fn ($error) => is_array($error) ? ($error['message'] ?? null) : $error)
        ->filter()
        ->values();
    $hasSlot = ! $slot->isEmpty();
@endphp

@if($hasSlot || $messages->isNotEmpty())
    <div role="alert"
         data-slot="field-error"
         {{ $attributes->merge(['class' => 'text-sm font-normal text-destructive']) }}>
        @if($hasSlot)
            {{ $slot }}
        @elseif($messages->count() === 1)
            {{ $messages->first() }}
        @else
            <ul class="ml-4 list-disc space-y-1">
                @foreach($messages as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
