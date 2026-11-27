@props([
    'label' => null,
    'error' => null,
    'hint' => null,
    'status' => 'idle',
    'statusMessage' => null,
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'accept' => null,
    'id' => null,
])

@php
    $name = (string) $attributes->get('name', '');
    $uploadId = $id ?: ($name ? 'file-' . $name : uniqid('file-'));
    $hasError = filled($error) || $status === 'error' || $status === 'rejected';
    $errorMessage = $error ?: $statusMessage;
    $hintId = $uploadId . '-hint';
    $errorId = $uploadId . '-error';
    $statusId = $uploadId . '-status';
    $describedBy = $hasError
        ? $errorId
        : collect([$hint ? $hintId : null, $status !== 'idle' ? $statusId : null])->filter()->implode(' ');
    $statusLabels = [
        'uploading' => __('ui-kit::ui.ui_uploading'),
        'success' => __('ui-kit::ui.ui_upload_success'),
        'error' => __('ui-kit::ui.ui_upload_error'),
        'rejected' => __('ui-kit::ui.ui_upload_rejected'),
    ];
    $statusLabel = $statusMessage ?: ($statusLabels[$status] ?? null);
    $statusClass = $status === 'success' ? 'text-success' : 'text-muted-foreground';
@endphp

<div data-upload-status="{{ $status }}" {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label for="{{ $uploadId }}" class="block text-sm font-medium leading-none">{{ $label }}@if($required) <span class="text-destructive" aria-hidden="true">*</span>@endif</label>
    @endif
    <input id="{{ $uploadId }}" type="file"
           @if($required) required @endif
           @if($disabled) disabled @endif
           @if($multiple) multiple @endif
           @if($accept) accept="{{ $accept }}" @endif
           @if($hasError) aria-invalid="true" @endif
           @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
           {{ $attributes->except(['class', 'id'])->merge(['class' => 'block h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base text-muted-foreground shadow-xs outline-none transition-[color,box-shadow] file:mr-3 file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 md:text-sm dark:bg-input/30 dark:aria-invalid:ring-destructive/40']) }}>
    @if($hint && !$hasError)<p id="{{ $hintId }}" class="text-sm text-muted-foreground">{{ $hint }}</p>@endif
    @if($hasError)
        <p id="{{ $errorId }}" class="text-sm text-destructive" role="alert">{{ $errorMessage ?: __('ui-kit::ui.ui_upload_error') }}</p>
    @elseif($statusLabel)
        <p id="{{ $statusId }}" class="text-sm {{ $statusClass }}" role="status" aria-live="polite">{{ $statusLabel }}</p>
    @endif
</div>
