@props([
    'items' => [],
    'action' => null,
    'method' => 'POST',
])

@php
    $total = count($items);
    $requiredFlags = array_map(fn ($item) => (bool) ($item['required'] ?? false), $items);
    $buttonBase = 'inline-flex h-9 items-center justify-center rounded-md px-4 text-sm font-medium shadow-xs outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50';
    $primary = $buttonBase.' bg-primary text-primary-foreground hover:bg-primary/90';
    $outline = $buttonBase.' border bg-background hover:bg-accent hover:text-accent-foreground';
@endphp

<form data-slot="questionnaire"
      novalidate
      x-ref="form"
      x-data="{
          active: 0,
          total: {{ $total }},
          required: @js($requiredFlags),
          invalidIndex: null,
          field(i) {
              return this.$refs.form.querySelector('[data-q=q' + i + ']');
          },
          answered(i) {
              const f = this.field(i);
              if (!f) { return true; }
              const picked = [...f.querySelectorAll('input[type=radio], input[type=checkbox]')].some((el) => el.checked);
              const typed = [...f.querySelectorAll('input[type=text]')].some((el) => el.value.trim() !== '');
              return picked || typed;
          },
          focusItem(i) {
              const f = this.field(i);
              const el = f ? f.querySelector('input') : null;
              if (el) { el.focus(); }
          },
          go(i) {
              this.active = i;
              this.invalidIndex = null;
              this.$nextTick(() => this.focusItem(i));
          },
          next() {
              if (this.required[this.active] && !this.answered(this.active)) {
                  this.invalidIndex = this.active;
                  this.$nextTick(() => this.focusItem(this.active));
                  return;
              }
              if (this.active < this.total - 1) { this.go(this.active + 1); }
          },
          previous() {
              if (this.active > 0) { this.go(this.active - 1); }
          },
          skip() {
              if (this.active < this.total - 1) { this.go(this.active + 1); }
          },
          submit(event) {
              if (this.active < this.total - 1) {
                  event.preventDefault();
                  this.next();
                  return;
              }
              for (let i = 0; i < this.total; i++) {
                  if (this.required[i] && !this.answered(i)) {
                      event.preventDefault();
                      this.go(i);
                      this.invalidIndex = i;
                      return;
                  }
              }
              if (!this.$refs.form.hasAttribute('action')) {
                  event.preventDefault();
                  this.$dispatch('questionnaire-submit', Object.fromEntries(new FormData(this.$refs.form)));
              }
          },
      }"
      x-on:submit="submit($event)"
      @if($action) action="{{ $action }}" method="{{ $method }}" @endif
      {{ $attributes->class(['space-y-6']) }}>
    @if($action && strtoupper($method) === 'POST')
        @csrf
    @endif

    <div data-slot="questionnaire-progress" class="space-y-2">
        <div class="text-xs font-medium text-muted-foreground" aria-live="polite">
            @foreach($items as $i => $item)
                <span x-show="active === {{ $i }}">{{ __('ui-kit::ui.ui_questionnaire_progress', ['current' => $i + 1, 'total' => $total]) }}</span>
            @endforeach
        </div>
        <div role="progressbar"
             aria-label="{{ __('ui-kit::ui.ui_questionnaire') }}"
             aria-valuemin="1"
             aria-valuemax="{{ $total }}"
             :aria-valuenow="active + 1"
             class="h-1.5 w-full overflow-hidden rounded-full bg-muted">
            <div class="h-full rounded-full bg-primary transition-all motion-reduce:transition-none" :style="{ width: ((active + 1) / total * 100) + '%' }"></div>
        </div>
    </div>

    <div class="space-y-8">
        @foreach($items as $i => $item)
            <x-ui.questionnaire-item
                :index="$i"
                :name="$item['name']"
                :prompt="$item['prompt']"
                :description="$item['description'] ?? null"
                :choices="$item['choices'] ?? []"
                :multiple="$item['multiple'] ?? false"
                :required="$item['required'] ?? false"
                :freeform="$item['freeform'] ?? false" />
        @endforeach
    </div>

    <div data-slot="questionnaire-actions" class="flex flex-wrap items-center gap-2">
        <button type="button" x-show="active > 0" x-on:click="previous()" class="{{ $outline }}">{{ __('ui-kit::ui.ui_questionnaire_previous') }}</button>
        <div class="ms-auto flex items-center gap-2">
            <button type="button" x-show="active < total - 1 && !required[active]" x-on:click="skip()" class="{{ $outline }}">{{ __('ui-kit::ui.ui_questionnaire_skip') }}</button>
            <button type="button" x-show="active < total - 1" x-on:click="next()" class="{{ $primary }}">{{ __('ui-kit::ui.ui_questionnaire_next') }}</button>
            <button type="submit" x-show="active === total - 1" class="{{ $primary }}">{{ __('ui-kit::ui.ui_questionnaire_submit') }}</button>
        </div>
    </div>
</form>
