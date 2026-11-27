<section id="bubble" data-ui-component="bubble" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_bubble') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <div class="space-y-3">
        <x-ui.bubble from="assistant">{{ __('ui-kit::showcase.ui_chat_assistant_message') }}</x-ui.bubble>
        <x-ui.bubble from="user">{{ __('ui-kit::showcase.ui_chat_user_message') }}</x-ui.bubble>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'default' => __('ui-kit::showcase.default'),
            'secondary' => __('ui-kit::showcase.ui_secondary'),
            'muted' => __('ui-kit::showcase.ui_muted'),
            'tinted' => __('ui-kit::showcase.ui_tinted'),
            'outline' => __('ui-kit::showcase.ui_outline'),
            'ghost' => __('ui-kit::showcase.ui_ghost'),
            'destructive' => __('ui-kit::showcase.ui_destructive'),
        ] as $bubbleVariant => $bubbleLabel)
            <div class="space-y-2">
                <p class="text-xs font-medium text-muted-foreground">{{ $bubbleLabel }}</p>
                <x-ui.bubble :variant="$bubbleVariant" align="start">{{ __('ui-kit::showcase.ui_chat_followup_message') }}</x-ui.bubble>
            </div>
        @endforeach
    </div>
</div>
</section>
