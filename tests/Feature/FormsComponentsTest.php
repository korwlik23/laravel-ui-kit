<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Korwlik23\UiKit\Tests\TestCase;

class FormsComponentsTest extends TestCase
{
    private const COMPONENTS = [
        'button-group',
        'input-group',
        'field',
        'native-select',
        'toggle',
        'toggle-group',
        'slider',
        'input-otp',
    ];

    public function test_showcase_exposes_every_forms_component_section(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        foreach (self::COMPONENTS as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_button_group_is_a_labelled_group_with_joined_children(): void
    {
        $html = Blade::render(
            '<x-ui.button-group orientation="vertical" label="Actions"><x-ui.button>One</x-ui.button><x-ui.button-group-separator /></x-ui.button-group>'
        );

        $this->assertStringContainsString('role="group"', $html);
        $this->assertStringContainsString('data-orientation="vertical"', $html);
        $this->assertStringContainsString('aria-label="Actions"', $html);
        $this->assertStringContainsString('data-slot="button-group-separator"', $html);
        $this->assertStringContainsString('role="separator"', $html);
        $this->assertStringContainsString('rounded-t-none', $html);
    }

    public function test_input_group_and_field_expose_group_and_invalid_contracts(): void
    {
        $html = Blade::render(
            '<x-ui.input-group><x-ui.input-group-addon>https://</x-ui.input-group-addon><x-ui.input-group-input name="site" aria-invalid="true" /><x-ui.input-group-text>.com</x-ui.input-group-text></x-ui.input-group>'
            .'<x-ui.field :invalid="true"><x-ui.field-label for="email">Email</x-ui.field-label><x-ui.field-description>Hint</x-ui.field-description><x-ui.field-error :errors="[\'Required\']" /></x-ui.field>'
        );

        $this->assertStringContainsString('data-slot="input-group-control"', $html);
        $this->assertStringContainsString('role="group"', $html);
        $this->assertStringContainsString('data-slot="input-group-addon"', $html);
        $this->assertStringContainsString('data-slot="input-group-text"', $html);
        $this->assertStringContainsString('data-invalid="true"', $html);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('data-slot="field-error"', $html);
    }

    public function test_field_error_lists_multiple_messages_and_renders_nothing_when_empty(): void
    {
        $many = Blade::render('<x-ui.field-error :errors="[\'First\', \'Second\']" />');
        $none = Blade::render('<x-ui.field-error />');

        $this->assertStringContainsString('<li>First</li>', $many);
        $this->assertStringContainsString('<li>Second</li>', $many);
        $this->assertStringNotContainsString('data-slot="field-error"', $none);
    }

    public function test_native_select_marks_invalid_state_and_links_the_error(): void
    {
        $html = Blade::render(
            '<x-ui.native-select name="plan" error="Required"><option value="free">Free</option></x-ui.native-select>'
        );

        $this->assertStringContainsString('data-slot="native-select"', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('aria-describedby="native-select-plan-error"', $html);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('appearance-none', $html);
    }

    public function test_toggle_exposes_aria_pressed_and_submits_only_when_pressed(): void
    {
        $html = Blade::render('<x-ui.toggle name="bold" value="1" :pressed="true">Bold</x-ui.toggle>');

        $this->assertStringContainsString('aria-pressed="true"', $html);
        $this->assertStringContainsString('x-bind:aria-pressed', $html);
        $this->assertStringContainsString('type="hidden" name="bold" value="1"', $html);
        $this->assertStringContainsString('x-bind:disabled="! pressed"', $html);
    }

    public function test_toggle_group_exposes_group_items_and_arrow_key_navigation(): void
    {
        $html = Blade::render(
            '<x-ui.toggle-group type="multiple" name="styles" :value="[\'bold\']" label="Styles">'
            .'<x-ui.toggle-group-item value="bold">Bold</x-ui.toggle-group-item>'
            .'<x-ui.toggle-group-item value="italic">Italic</x-ui.toggle-group-item>'
            .'</x-ui.toggle-group>'
        );

        $this->assertStringContainsString('role="group"', $html);
        $this->assertStringContainsString('aria-label="Styles"', $html);
        $this->assertStringContainsString('data-type="multiple"', $html);
        $this->assertStringContainsString('data-slot="toggle-group-item"', $html);
        $this->assertStringContainsString('x-bind:aria-pressed', $html);
        $this->assertStringContainsString('x-on:keydown.arrow-right', $html);
        $this->assertStringContainsString('x-on:keydown.arrow-left', $html);
        $this->assertStringContainsString('styles[]', $html);
        $this->assertStringContainsString('x-for', $html);
    }

    public function test_slider_renders_single_input_with_aria_valuetext(): void
    {
        $html = Blade::render('<x-ui.slider name="volume" :value="40" unit="%" aria-label="Volume" />');

        $this->assertStringContainsString('type="range"', $html);
        $this->assertStringContainsString('name="volume"', $html);
        $this->assertStringContainsString('aria-valuetext="40%"', $html);
        $this->assertStringContainsString('aria-label="Volume"', $html);
    }

    public function test_slider_range_mode_renders_two_named_thumbs_with_labels(): void
    {
        $html = Blade::render('<x-ui.slider name="price" :range="true" :value="20" :value-end="80" unit="%" />');

        $this->assertSame(2, substr_count($html, 'type="range"'));
        $this->assertSame(2, substr_count($html, 'name="price[]"'));
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_slider_start').'"', $html);
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_slider_end').'"', $html);
        $this->assertStringContainsString('aria-valuetext="80%"', $html);
    }

    public function test_input_otp_renders_slots_with_otp_contract_and_hidden_combined_input(): void
    {
        $html = Blade::render(
            '<x-ui.input-otp name="code" value="12" :length="4">'
            .'<x-ui.input-otp-group><x-ui.input-otp-slot :index="0" /><x-ui.input-otp-slot :index="1" /></x-ui.input-otp-group>'
            .'<x-ui.input-otp-separator />'
            .'<x-ui.input-otp-group><x-ui.input-otp-slot :index="2" /><x-ui.input-otp-slot :index="3" /></x-ui.input-otp-group>'
            .'</x-ui.input-otp>'
        );

        $this->assertSame(4, substr_count($html, 'data-slot="input-otp-slot"'));
        $this->assertStringContainsString('autocomplete="one-time-code"', $html);
        $this->assertStringContainsString('inputmode="numeric"', $html);
        $this->assertStringContainsString('type="hidden" name="code" value="12"', $html);
        $this->assertStringContainsString('data-slot="input-otp-separator"', $html);
        $this->assertStringContainsString('role="separator"', $html);
    }

    public function test_input_otp_error_is_announced_and_linked_from_slots(): void
    {
        $html = Blade::render('<x-ui.input-otp name="pin" :length="4" error="Invalid code"><x-ui.input-otp-slot :index="0" /></x-ui.input-otp>');

        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('Invalid code', $html);
        $this->assertStringContainsString('aria-describedby', $html);
    }
}
