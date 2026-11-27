@props(['index' => 0])

<input type="text"
       inputmode="numeric"
       data-slot="input-otp-slot"
       data-index="{{ $index }}"
       autocomplete="{{ (int) $index === 0 ? 'one-time-code' : 'off' }}"
       aria-label="{{ __('ui-kit::ui.ui_otp_digit', ['position' => (int) $index + 1]) }}"
       x-bind:value="chars[{{ $index }}] ?? ''"
       x-bind:disabled="disabled"
       x-bind:aria-invalid="invalid ? 'true' : 'false'"
       x-bind:aria-describedby="invalid ? errorId : null"
       x-on:input="input($event, {{ $index }})"
       x-on:keydown.backspace="back($event, {{ $index }})"
       x-on:keydown.arrow-left.prevent="focusAt({{ $index }} - 1)"
       x-on:keydown.arrow-right.prevent="focusAt({{ $index }} + 1)"
       x-on:paste="paste($event, {{ $index }})"
       x-on:focus="$event.target.select()"
       {{ $attributes->merge(['class' => 'h-9 w-9 border-y border-r border-input bg-transparent text-center text-sm shadow-xs transition-[color,box-shadow] outline-none first:rounded-l-md first:border-l last:rounded-r-md focus:z-10 focus:border-ring focus:ring-[3px] focus:ring-ring/50 aria-invalid:border-destructive aria-invalid:ring-[3px] aria-invalid:ring-destructive/20 dark:bg-input/30 dark:aria-invalid:ring-destructive/40 disabled:cursor-not-allowed disabled:opacity-50']) }}>
