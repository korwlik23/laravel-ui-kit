@props([
    'name' => null,
    'value' => null,
    'end' => null,
    'mode' => 'single',
    'min' => null,
    'max' => null,
    'framed' => true,
])

@php
    $isRange = $mode === 'range';
    $config = [
        'value' => $value ?: null,
        'end' => $isRange ? ($end ?: null) : null,
        'mode' => $isRange ? 'range' : 'single',
        'min' => $min ?: null,
        'max' => $max ?: null,
    ];
    $prevLabel = __('ui-kit::ui.ui_previous_month');
    $nextLabel = __('ui-kit::ui.ui_next_month');
@endphp

@once
<script>
    window.uiCalendar = function (config) {
        const pad = (n) => String(n).padStart(2, '0');
        const iso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        const parse = (s) => { const [y, m, d] = s.split('-').map(Number); return new Date(y, m - 1, d); };
        const locale = document.documentElement.lang || undefined;
        const weekShort = new Intl.DateTimeFormat(locale, { weekday: 'short' });
        const weekNarrow = new Intl.DateTimeFormat(locale, { weekday: 'narrow' });
        const weekLong = new Intl.DateTimeFormat(locale, { weekday: 'long' });
        const dayFull = new Intl.DateTimeFormat(locale, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        const monthFmt = new Intl.DateTimeFormat(locale, { month: 'long', year: 'numeric' });
        const todayIso = iso(new Date());
        const focusStart = config.value || todayIso;
        const base = parse(focusStart);
        return {
            mode: config.mode,
            start: config.value,
            end: config.end,
            min: config.min,
            max: config.max,
            focus: focusStart,
            year: base.getFullYear(),
            month: base.getMonth(),
            weekdays: Array.from({ length: 7 }, (_, i) => {
                const d = new Date(2024, 0, 7 + i);
                // Some locales (e.g. th) return full names for "short"; fall back to "narrow" so headers fit size-8 cells.
                const short = weekShort.format(d);
                return { short: short.length > 3 ? weekNarrow.format(d) : short, long: weekLong.format(d) };
            }),
            caption() { return monthFmt.format(new Date(this.year, this.month, 1)); },
            weeks() {
                const first = new Date(this.year, this.month, 1);
                const origin = new Date(this.year, this.month, 1 - first.getDay());
                return Array.from({ length: 6 }, (_, w) => Array.from({ length: 7 }, (_, i) => {
                    return this.cell(new Date(origin.getFullYear(), origin.getMonth(), origin.getDate() + w * 7 + i));
                }));
            },
            cell(d) {
                const key = iso(d);
                const range = this.mode === 'range';
                return {
                    key,
                    day: d.getDate(),
                    label: dayFull.format(d),
                    outside: d.getMonth() !== this.month,
                    selected: key === this.start || (range && key === this.end),
                    inRange: range && !!this.start && !!this.end && key > this.start && key < this.end,
                    today: key === todayIso,
                    disabled: !!((this.min && key < this.min) || (this.max && key > this.max)),
                    focus: key === this.focus,
                };
            },
            pick(key) {
                if (this.mode !== 'range') { this.start = key; this.end = null; }
                else if (!this.start || this.end || key < this.start) { this.start = key; this.end = null; }
                else { this.end = key; }
                // Lets wrappers such as x-ui.date-picker react: detail.value is the picked day, start/end the range.
                this.$dispatch('calendar-select', { value: key, start: this.start, end: this.end });
            },
            sync(key) {
                const d = parse(key);
                this.focus = key;
                this.year = d.getFullYear();
                this.month = d.getMonth();
            },
            shift(months) {
                const d = parse(this.focus);
                const target = new Date(d.getFullYear(), d.getMonth() + months, 1);
                target.setDate(Math.min(d.getDate(), new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate()));
                this.sync(iso(target));
            },
            move(days) {
                const d = parse(this.focus);
                d.setDate(d.getDate() + days);
                this.sync(iso(d));
                this.$nextTick(() => this.focusDay());
            },
            focusDay() { this.$root.querySelector(`[data-iso="${this.focus}"]`)?.focus(); },
            keydown(event) {
                const steps = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
                const weekday = parse(this.focus).getDay();
                if (event.key in steps) {
                    event.preventDefault();
                    this.move(steps[event.key]);
                } else if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    this.move(event.key === 'Home' ? -weekday : 6 - weekday);
                } else if (event.key === 'PageUp' || event.key === 'PageDown') {
                    event.preventDefault();
                    this.shift(event.key === 'PageUp' ? -1 : 1);
                    this.$nextTick(() => this.focusDay());
                }
            },
        };
    };
</script>
@endonce

<div data-slot="calendar" x-data="uiCalendar(@js($config))" {{ $attributes->merge(['class' => 'w-fit p-3' . ($framed ? ' rounded-md border bg-background shadow-xs' : '')]) }}>
    <div class="flex items-center justify-between gap-2 pb-3">
        <button type="button" x-on:click="shift(-1)" aria-label="{{ $prevLabel }}" class="inline-flex size-7 items-center justify-center rounded-md border border-input bg-transparent shadow-xs outline-none hover:bg-accent hover:text-accent-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
            <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <div x-text="caption()" aria-live="polite" class="text-sm font-medium"></div>
        <button type="button" x-on:click="shift(1)" aria-label="{{ $nextLabel }}" class="inline-flex size-7 items-center justify-center rounded-md border border-input bg-transparent shadow-xs outline-none hover:bg-accent hover:text-accent-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
            <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
    </div>

    <div role="grid" aria-label="{{ __('ui-kit::ui.ui_calendar') }}" x-on:keydown="keydown($event)" class="text-center">
        <div role="row" class="grid grid-cols-7 gap-1">
            <template x-for="weekday in weekdays" :key="weekday.long">
                <div role="columnheader" x-bind:aria-label="weekday.long" x-text="weekday.short" class="size-8 text-[0.8rem] leading-8 font-normal text-muted-foreground"></div>
            </template>
        </div>
        <template x-for="(week, index) in weeks()" :key="index">
            <div role="row" class="mt-1 grid grid-cols-7 gap-1">
                <template x-for="day in week" :key="day.key">
                    <button type="button" role="gridcell" x-bind:data-iso="day.key"
                            x-bind:aria-label="day.label"
                            x-bind:aria-selected="day.selected ? 'true' : 'false'"
                            x-bind:tabindex="day.focus ? 0 : -1"
                            x-bind:disabled="day.disabled"
                            x-on:click="pick(day.key)"
                            x-on:focus="focus = day.key"
                            x-bind:class="{
                                'bg-primary text-primary-foreground hover:bg-primary/90': day.selected,
                                'bg-accent text-accent-foreground rounded-none': day.inRange,
                                'bg-accent text-accent-foreground': day.today && !day.selected && !day.inRange,
                                'text-muted-foreground opacity-50': day.outside,
                                'opacity-40 pointer-events-none': day.disabled,
                                'hover:bg-accent hover:text-accent-foreground': !day.selected && !day.disabled,
                            }"
                            class="inline-flex size-8 items-center justify-center rounded-md text-sm font-normal outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed"
                            x-text="day.day"></button>
                </template>
            </div>
        </template>
    </div>

    @if($name)
        @if($isRange)
            <input type="hidden" name="{{ $name }}[start]" x-bind:value="start ?? ''">
            <input type="hidden" name="{{ $name }}[end]" x-bind:value="end ?? ''">
        @else
            <input type="hidden" name="{{ $name }}" x-bind:value="start ?? ''">
        @endif
    @endif
</div>
