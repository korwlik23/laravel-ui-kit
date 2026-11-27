<section id="input-otp" data-ui-component="input-otp" class="{{ $sectionClass }}">
<h2 class="mb-4 text-2xl font-semibold tracking-tight">{{ __('ui-kit::showcase.ui_input_otp') }}</h2>
<div class="{{ $panelClass }} space-y-8">
    <x-ui.input-otp name="showcase_otp" value="123" :label="__('ui-kit::showcase.ui_verification_code')" :length="6">
        <x-ui.input-otp-group>
            <x-ui.input-otp-slot :index="0" />
            <x-ui.input-otp-slot :index="1" />
            <x-ui.input-otp-slot :index="2" />
        </x-ui.input-otp-group>
        <x-ui.input-otp-separator />
        <x-ui.input-otp-group>
            <x-ui.input-otp-slot :index="3" />
            <x-ui.input-otp-slot :index="4" />
            <x-ui.input-otp-slot :index="5" />
        </x-ui.input-otp-group>
    </x-ui.input-otp>
    <x-ui.input-otp name="showcase_otp_error" :length="4" :error="__('ui-kit::showcase.ui_invalid_code')" :label="__('ui-kit::showcase.ui_invalid')">
        <x-ui.input-otp-group>
            <x-ui.input-otp-slot :index="0" />
            <x-ui.input-otp-slot :index="1" />
            <x-ui.input-otp-slot :index="2" />
            <x-ui.input-otp-slot :index="3" />
        </x-ui.input-otp-group>
    </x-ui.input-otp>
    <x-ui.input-otp name="showcase_otp_disabled" :length="4" :disabled="true" :label="__('ui-kit::showcase.ui_disabled')">
        <x-ui.input-otp-group>
            <x-ui.input-otp-slot :index="0" />
            <x-ui.input-otp-slot :index="1" />
            <x-ui.input-otp-slot :index="2" />
            <x-ui.input-otp-slot :index="3" />
        </x-ui.input-otp-group>
    </x-ui.input-otp>
</div>
</section>
