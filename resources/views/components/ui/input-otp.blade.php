@props([
    'length' => 6,
    'name' => null,
    'value' => '',
    'label' => null,
    'error' => null,
    'disabled' => false,
])

@php
    $count = max(1, (int) $length);
    $digits = str_split(preg_replace('/\D/', '', (string) $value));
    $chars = array_slice(array_pad($digits, $count, ''), 0, $count);
    $fieldName = (string) ($name ?? '');
    $groupId = 'otp-' . ($fieldName !== '' ? $fieldName : uniqid());
    $errorId = $groupId . '-error';
    $hasError = filled($error) || ($fieldName !== '' && isset($errors) && $errors->has($fieldName));
    $errorMessage = $error ?: (($fieldName !== '' && isset($errors)) ? $errors->first($fieldName) : '');
@endphp

<div role="group"
     data-slot="input-otp"
     @if($label) aria-label="{{ $label }}" @endif
     x-data="{
         n: {{ $count }},
         chars: @js($chars),
         invalid: {{ $hasError ? 'true' : 'false' }},
         disabled: {{ $disabled ? 'true' : 'false' }},
         errorId: @js($errorId),
         get code() { return this.chars.join(''); },
         slot(i) { return this.$root.querySelector('[data-index=&quot;' + i + '&quot;]'); },
         focusAt(i) {
             if (i < 0 || i >= this.n) return;
             const el = this.slot(i);
             if (el) el.focus();
         },
         fill(i, digits) {
             let k = i;
             for (const ch of digits) {
                 if (k >= this.n) break;
                 this.chars[k] = ch;
                 k++;
             }
             const el = this.slot(i);
             if (el) el.value = this.chars[i] ?? '';
             this.focusAt(Math.min(k, this.n - 1));
         },
         input(e, i) {
             const raw = e.target.value.replace(/\D/g, '');
             const next = raw.length > 1 && raw[0] === this.chars[i] ? raw.slice(1) : raw;
             if (next === '') {
                 this.chars[i] = '';
                 e.target.value = '';
                 return;
             }
             this.fill(i, next);
         },
         back(e, i) {
             e.preventDefault();
             if (this.chars[i]) {
                 this.chars[i] = '';
                 e.target.value = '';
                 return;
             }
             if (i > 0) {
                 this.chars[i - 1] = '';
                 this.focusAt(i - 1);
             }
         },
         paste(e, i) {
             e.preventDefault();
             const text = (e.clipboardData ? e.clipboardData.getData('text') : '').replace(/\D/g, '');
             if (text) this.fill(i, text);
         }
     }"
     {{ $attributes->merge(['class' => 'flex flex-col items-start gap-2']) }}>
    <div class="flex items-center">
        {{ $slot }}
    </div>

    @if($hasError)
        <p id="{{ $errorId }}" role="alert" class="text-sm text-destructive">{{ $errorMessage }}</p>
    @endif

    @if($fieldName !== '')
        <input type="hidden" name="{{ $fieldName }}" value="{{ implode('', $chars) }}" x-bind:value="code">
    @endif
</div>
