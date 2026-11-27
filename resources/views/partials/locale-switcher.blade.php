@php
    $locales = config('ui-kit.locales', []);
    $currentLocale = app()->getLocale();
    $localeUrl = url(str_replace('{locale}', '__LOCALE__', config('ui-kit.locale_url', '/lang/{locale}')));
@endphp
@if(count($locales) > 1)
    <div>
        <label class="sr-only" for="ui-kit-locale-{{ $id ?? 'topbar' }}">{{ __('ui-kit::ui.language') }}</label>
        <select id="ui-kit-locale-{{ $id ?? 'topbar' }}" data-locale-url="{{ $localeUrl }}"
            onchange="window.location.href = this.dataset.localeUrl.replace('__LOCALE__', encodeURIComponent(this.value))"
            class="h-9 rounded-md border border-input bg-transparent px-2.5 text-xs font-semibold outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">
            @foreach($locales as $code => $label)
                <option value="{{ $code }}" @selected($currentLocale === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
@endif
