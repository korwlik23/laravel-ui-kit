@props([
    'defaultValue' => null,
    'id' => null,
])

@php
    $uid = $id ?: uniqid('tabs-');
@endphp

<div
    data-slot="tabs"
    x-data='{
        uid: {{ json_encode($uid) }},
        value: {{ json_encode($defaultValue) }},
        move(event) {
            const tabs = Array.from(event.currentTarget.closest("[role=tablist]").querySelectorAll("[role=tab]:not(:disabled)"));
            const index = tabs.indexOf(event.currentTarget);
            const last = tabs.length - 1;
            const targets = { ArrowRight: index >= last ? 0 : index + 1, ArrowLeft: index <= 0 ? last : index - 1, Home: 0, End: last };
            if (!(event.key in targets)) return;
            event.preventDefault();
            const next = tabs[targets[event.key]];
            next.click();
            next.focus();
        }
    }'
    {{ $attributes->merge(['class' => 'flex w-full flex-col gap-2']) }}
>
    {{ $slot }}
</div>
