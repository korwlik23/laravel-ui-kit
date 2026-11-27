<section id="accordion" data-ui-component="accordion" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_accordion') }}</h2>
<div class="{{ $panelClass }} space-y-6">
    <x-ui.accordion type="single" collapsible value="faq-1">
        <x-ui.accordion-item value="faq-1">
            <x-ui.accordion-trigger>{{ __('ui-kit::showcase.ui_faq_1_question') }}</x-ui.accordion-trigger>
            <x-ui.accordion-content>{{ __('ui-kit::showcase.ui_faq_1_answer') }}</x-ui.accordion-content>
        </x-ui.accordion-item>
        <x-ui.accordion-item value="faq-2">
            <x-ui.accordion-trigger>{{ __('ui-kit::showcase.ui_faq_2_question') }}</x-ui.accordion-trigger>
            <x-ui.accordion-content>{{ __('ui-kit::showcase.ui_faq_2_answer') }}</x-ui.accordion-content>
        </x-ui.accordion-item>
        <x-ui.accordion-item value="faq-3">
            <x-ui.accordion-trigger>{{ __('ui-kit::showcase.ui_faq_3_question') }}</x-ui.accordion-trigger>
            <x-ui.accordion-content>{{ __('ui-kit::showcase.ui_faq_3_answer') }}</x-ui.accordion-content>
        </x-ui.accordion-item>
    </x-ui.accordion>
    <x-ui.accordion type="multiple" :value="['faq-2']">
        <x-ui.accordion-item value="faq-1">
            <x-ui.accordion-trigger>{{ __('ui-kit::showcase.ui_faq_1_question') }}</x-ui.accordion-trigger>
            <x-ui.accordion-content>{{ __('ui-kit::showcase.ui_faq_1_answer') }}</x-ui.accordion-content>
        </x-ui.accordion-item>
        <x-ui.accordion-item value="faq-2">
            <x-ui.accordion-trigger>{{ __('ui-kit::showcase.ui_faq_2_question') }}</x-ui.accordion-trigger>
            <x-ui.accordion-content>{{ __('ui-kit::showcase.ui_faq_2_answer') }}</x-ui.accordion-content>
        </x-ui.accordion-item>
    </x-ui.accordion>
</div>
</section>
