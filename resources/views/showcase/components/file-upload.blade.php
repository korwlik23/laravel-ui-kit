<section id="file-upload" data-ui-component="file-upload" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_file_upload') }}</h2>
<div class="{{ $panelClass }} grid gap-6 md:grid-cols-2">
    <x-ui.file-upload name="showcase_attachment" :label="__('ui-kit::showcase.ui_attachment')" :hint="__('ui-kit::showcase.ui_file_hint')" accept=".pdf,.doc,.docx" />
    <x-ui.file-upload name="showcase_file_status" :label="__('ui-kit::showcase.ui_attachment')" status="uploading" />
    <x-ui.file-upload name="showcase_file_success" :label="__('ui-kit::showcase.ui_attachment')" status="success" :status-message="__('ui-kit::showcase.ui_upload_success')" />
    <x-ui.file-upload name="showcase_file_error" :label="__('ui-kit::showcase.ui_attachment')" status="rejected" :status-message="__('ui-kit::showcase.ui_upload_rejected')" />
</div>
</section>
