@props([
    'index' => 0,
    'name',
    'prompt',
    'description' => null,
    'choices' => [],
    'multiple' => false,
    'required' => false,
    'freeform' => false,
])

@php
    $id = 'q'.$index;
    $inputType = $multiple ? 'checkbox' : 'radio';
    $inputName = $multiple ? $name.'[]' : $name;
    $descriptionId = $id.'-description';
    $invalid = ':aria-invalid="invalidIndex === '.$index.' ? \'true\' : null"';
@endphp

<fieldset data-slot="questionnaire-item"
          data-q="{{ $id }}"
          data-required="{{ $required ? 'true' : 'false' }}"
          x-show="active === {{ $index }}"
          {{ $attributes->class(['min-w-0 space-y-4 border-0 p-0']) }}>
    <legend data-slot="questionnaire-title" class="mb-1 text-base font-semibold text-foreground">{{ $prompt }}</legend>

    @if($description)
        <p id="{{ $descriptionId }}" data-slot="questionnaire-description" class="-mt-2 text-sm text-muted-foreground">{{ $description }}</p>
    @endif

    <div role="{{ $multiple ? 'group' : 'radiogroup' }}"
         @if(! $multiple && $required) aria-required="true" @endif
         @if($description) aria-describedby="{{ $descriptionId }}" @endif
         class="grid gap-2">
        @foreach($choices as $choice)
            <label class="flex cursor-pointer items-center gap-3 rounded-md border bg-background p-3 text-sm text-foreground has-[:checked]:border-primary has-[:focus-visible]:ring-[3px] has-[:focus-visible]:ring-ring/50">
                <input type="{{ $inputType }}"
                       name="{{ $inputName }}"
                       value="{{ $choice['value'] }}"
                       class="size-4 shrink-0 accent-primary"
                       {!! $invalid !!}>
                <span>{{ $choice['label'] }}</span>
            </label>
        @endforeach
    </div>

    @if($freeform)
        <input type="text"
               name="{{ $name }}__other"
               aria-label="{{ __('ui-kit::ui.ui_questionnaire_other') }}"
               {!! $invalid !!}
               class="flex h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive">
    @endif

    <p data-slot="questionnaire-error"
       role="alert"
       x-show="invalidIndex === {{ $index }}"
       class="text-sm font-medium text-destructive">{{ __('ui-kit::ui.ui_questionnaire_required') }}</p>
</fieldset>
