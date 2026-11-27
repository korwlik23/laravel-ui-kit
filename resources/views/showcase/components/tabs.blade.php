<section id="tabs" data-ui-component="tabs" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_tabs') }}</h2>
<div class="{{ $panelClass }}">
    <x-ui.tabs default-value="account" class="max-w-md">
        <x-ui.tabs-list>
            <x-ui.tabs-trigger value="account">{{ __('ui-kit::showcase.ui_tab_account') }}</x-ui.tabs-trigger>
            <x-ui.tabs-trigger value="password">{{ __('ui-kit::showcase.ui_tab_password') }}</x-ui.tabs-trigger>
        </x-ui.tabs-list>
        <x-ui.tabs-content value="account" class="rounded-md border p-4 text-sm">{{ __('ui-kit::showcase.ui_tab_account_body') }}</x-ui.tabs-content>
        <x-ui.tabs-content value="password" class="rounded-md border p-4 text-sm">{{ __('ui-kit::showcase.ui_tab_password_body') }}</x-ui.tabs-content>
    </x-ui.tabs>
</div>
</section>
