@php
    $aiThread = [
        ['from' => 'user', 'text' => __('ui-kit::showcase.ui_chat_user_message')],
        ['from' => 'assistant', 'text' => __('ui-kit::showcase.ui_chat_assistant_message')],
        ['from' => 'user', 'text' => __('ui-kit::showcase.ui_chat_followup_message')],
        ['from' => 'assistant', 'text' => __('ui-kit::showcase.ui_chat_assistant_message')],
        ['from' => 'user', 'text' => __('ui-kit::showcase.ui_chat_user_message')],
        ['from' => 'assistant', 'text' => __('ui-kit::showcase.ui_chat_followup_message')],
        ['from' => 'user', 'text' => __('ui-kit::showcase.ui_chat_followup_message')],
        ['from' => 'assistant', 'text' => __('ui-kit::showcase.ui_chat_error_message'), 'variant' => 'destructive'],
    ];
    $aiQuestionnaire = [
        [
            'name' => 'role',
            'prompt' => __('ui-kit::showcase.ui_q_role'),
            'description' => __('ui-kit::showcase.ui_q_role_desc'),
            'required' => true,
            'choices' => [
                ['value' => 'developer', 'label' => __('ui-kit::showcase.ui_q_role_developer')],
                ['value' => 'designer', 'label' => __('ui-kit::showcase.ui_q_role_designer')],
                ['value' => 'other', 'label' => __('ui-kit::showcase.ui_q_role_other')],
            ],
        ],
        [
            'name' => 'tools',
            'prompt' => __('ui-kit::showcase.ui_q_tools'),
            'description' => __('ui-kit::showcase.ui_q_tools_desc'),
            'multiple' => true,
            'choices' => [
                ['value' => 'git', 'label' => __('ui-kit::showcase.ui_q_tools_git')],
                ['value' => 'docker', 'label' => __('ui-kit::showcase.ui_q_tools_docker')],
                ['value' => 'ci', 'label' => __('ui-kit::showcase.ui_q_tools_ci')],
            ],
        ],
        [
            'name' => 'feedback',
            'prompt' => __('ui-kit::showcase.ui_q_feedback'),
            'description' => __('ui-kit::showcase.ui_q_feedback_desc'),
            'freeform' => true,
        ],
    ];
    $aiImageSrc = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 80 60'%3E%3Crect width='80' height='60' fill='%23a1a1aa'/%3E%3Ccircle cx='58' cy='20' r='8' fill='%23e4e4e7'/%3E%3Cpath d='M0 60 L28 30 L46 46 L58 36 L80 60Z' fill='%2371717a'/%3E%3C/svg%3E";
    $aiCode = "<?php\n\nuse Illuminate\\Support\\Facades\\Route;\n\nRoute::get('/ui-component', fn () => view('ui-components'));";
    $aiFileIcon = '<svg class="size-4" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>';
    $aiCheckIcon = '<svg class="size-4 text-success" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>';
    $aiAlertIcon = '<svg class="size-4" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>';
    $aiCopyIcon = '<svg class="size-3.5" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75" /></svg>';
@endphp

<section id="attachment" data-ui-component="attachment" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_attachment') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.attachment-group :label="__('ui-kit::showcase.ui_attachment_list')">
        <x-ui.attachment>
            <x-ui.attachment-media>{!! $aiFileIcon !!}</x-ui.attachment-media>
            <x-ui.attachment-content>
                <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_pdf') }}</x-ui.attachment-title>
                <x-ui.attachment-description>{{ __('ui-kit::showcase.ui_sample_type_pdf') }} · {{ __('ui-kit::showcase.ui_sample_size') }}</x-ui.attachment-description>
            </x-ui.attachment-content>
            <x-ui.attachment-actions>
                <x-ui.attachment-action :label="__('ui-kit::showcase.ui_attachment_remove')" />
            </x-ui.attachment-actions>
        </x-ui.attachment>

        <x-ui.attachment state="uploading">
            <x-ui.attachment-media>{!! $aiFileIcon !!}</x-ui.attachment-media>
            <x-ui.attachment-content>
                <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_failed_file') }}</x-ui.attachment-title>
                <x-ui.attachment-description>{{ __('ui-kit::showcase.ui_uploading') }}</x-ui.attachment-description>
            </x-ui.attachment-content>
            <x-ui.attachment-actions>
                <x-ui.attachment-action :label="__('ui-kit::showcase.ui_attachment_remove')" />
            </x-ui.attachment-actions>
        </x-ui.attachment>

        <x-ui.attachment state="error">
            <x-ui.attachment-media>{!! $aiAlertIcon !!}</x-ui.attachment-media>
            <x-ui.attachment-content>
                <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_failed_file') }}</x-ui.attachment-title>
                <x-ui.attachment-description>{{ __('ui-kit::showcase.ui_attachment_failed') }}</x-ui.attachment-description>
            </x-ui.attachment-content>
            <x-ui.attachment-actions>
                <x-ui.attachment-action :label="__('ui-kit::showcase.ui_attachment_remove')" />
            </x-ui.attachment-actions>
        </x-ui.attachment>
    </x-ui.attachment-group>

    <div class="grid gap-4 md:grid-cols-2">
        <x-ui.attachment orientation="vertical">
            <x-ui.attachment-media variant="image" :src="$aiImageSrc" :alt="__('ui-kit::showcase.ui_sample_image')" />
            <x-ui.attachment-content>
                <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_image') }}</x-ui.attachment-title>
                <x-ui.attachment-description>{{ __('ui-kit::showcase.ui_sample_type_image') }} · {{ __('ui-kit::showcase.ui_sample_size') }}</x-ui.attachment-description>
            </x-ui.attachment-content>
        </x-ui.attachment>

        <div class="space-y-3">
            <p class="text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_size_sm') }}</p>
            <x-ui.attachment size="sm">
                <x-ui.attachment-media>{!! $aiFileIcon !!}</x-ui.attachment-media>
                <x-ui.attachment-content>
                    <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_pdf') }}</x-ui.attachment-title>
                    <x-ui.attachment-description>{{ __('ui-kit::showcase.ui_sample_size') }}</x-ui.attachment-description>
                </x-ui.attachment-content>
            </x-ui.attachment>
            <p class="text-xs font-medium text-muted-foreground">{{ __('ui-kit::showcase.ui_size_xs') }}</p>
            <x-ui.attachment size="xs">
                <x-ui.attachment-media>{!! $aiFileIcon !!}</x-ui.attachment-media>
                <x-ui.attachment-content>
                    <x-ui.attachment-title>{{ __('ui-kit::showcase.ui_sample_pdf') }}</x-ui.attachment-title>
                </x-ui.attachment-content>
            </x-ui.attachment>
        </div>
    </div>
</div>
</section>
