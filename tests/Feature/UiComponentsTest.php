<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Korwlik23\UiKit\Tests\TestCase;

class UiComponentsTest extends TestCase
{
    public function test_component_showcase_is_public_and_renders_its_view(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertViewIs('ui-kit::showcase.index')
            ->assertSee(__('ui-kit::showcase.ui_showcase_title'));
    }

    public function test_component_showcase_exposes_the_shared_ui_baseline(): void
    {
        $response = $this->get('/ui-component');

        foreach ([
            'button', 'input', 'select', 'textarea', 'badge', 'alert', 'card', 'empty',
            'table', 'th', 'tr', 'td', 'page-header', 'dropdown-menu', 'dialog', 'stat-card',
            'checkbox', 'radio', 'switch', 'skeleton', 'spinner', 'toast', 'notification',
            'drawer', 'sheet', 'tooltip', 'date-picker', 'file-upload',
        ] as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_every_showcase_demo_file_is_rendered_exactly_once(): void
    {
        $html = $this->get('/ui-component')->assertOk()->getContent();
        $files = glob(self::kitPath('resources/views/showcase/components/*.blade.php'));

        $this->assertNotEmpty($files);
        foreach ($files as $file) {
            $id = basename($file, '.blade.php');
            $this->assertSame(1, substr_count($html, 'data-ui-component="'.$id.'" class='), "Showcase section for [{$id}] must render exactly once.");
        }
    }

    public function test_replaced_starter_components_are_gone(): void
    {
        foreach (['modal', 'dropdown', 'dropdown-item', 'loader'] as $removed) {
            $this->assertFileDoesNotExist(self::kitPath("resources/views/components/ui/{$removed}.blade.php"));
        }
    }

    public function test_component_showcase_exposes_accessible_component_states(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('aria-busy="true"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('disabled', false)
            ->assertSee('role="alert"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-expanded', false)
            ->assertSee('role="switch"', false)
            ->assertSee('aria-checked="true"', false)
            ->assertSee('role="status"', false)
            ->assertSee('role="tooltip"', false)
            ->assertSee('role="listbox"', false)
            ->assertSee('type="file"', false)
            ->assertSee('name="showcase_readonly"', false)
            ->assertSee('name="showcase_disabled_select"', false)
            ->assertSee('name="showcase_disabled_textarea"', false)
            ->assertSee('name="showcase_start_date"', false)
            ->assertSee('data-upload-status="success"', false)
            ->assertSee('data-ui-state="loading"', false)
            ->assertSee('data-ui-state="empty"', false)
            ->assertSee('data-ui-state="error"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('x-bind:aria-checked', false)
            ->assertSee('x-on:click="show = false"', false)
            ->assertSee('data-upload-status="uploading"', false)
            ->assertSee('data-upload-status="rejected"', false);
    }

    public function test_drawer_is_a_bottom_panel_with_focus_management(): void
    {
        $html = Blade::render('<x-ui.drawer id="d" title="Goal"><button type="button">Save</button></x-ui.drawer>');

        $this->assertStringContainsString('x-on:keydown.escape.window="if (open) closeDrawer()"', $html);
        $this->assertStringContainsString('x-on:open-drawer.window="if ($event.detail?.id ===', $html);
        $this->assertStringContainsString('x-on:close-drawer.window="if ($event.detail?.id ===', $html);
        $this->assertStringContainsString('x-on:click.self="closeDrawer()"', $html);
        $this->assertStringContainsString('x-on:keydown="trapFocus($event)"', $html);
        $this->assertStringContainsString('x-transition:enter-start="translate-y-full"', $html);
        $this->assertStringContainsString('inset-x-0 bottom-0', $html);
        $this->assertStringContainsString('aria-labelledby="d-title"', $html);
    }

    public function test_dialog_uses_the_shared_focus_management_contract(): void
    {
        $html = Blade::render(
            '<x-ui.dialog id="focus-dialog" title="Focus dialog" description="Details"><button type="button">First action</button></x-ui.dialog>'
        );

        $this->assertStringContainsString('openDialog()', $html);
        $this->assertStringContainsString('closeDialog()', $html);
        $this->assertStringContainsString('x-on:open-dialog.window', $html);
        $this->assertStringContainsString('x-on:keydown="trapFocus($event)"', $html);
        $this->assertStringContainsString('x-bind:aria-hidden="!open"', $html);
        $this->assertStringContainsString('aria-describedby="focus-dialog-description"', $html);
    }

    public function test_select_is_a_listbox_backed_by_a_hidden_native_select(): void
    {
        $html = Blade::render(
            '<x-ui.select name="plan" label="Plan" placeholder="Choose" :required="true"><option value="free">Free</option><option value="pro" disabled>Pro</option></x-ui.select>'
        );

        $this->assertStringContainsString('role="combobox"', $html);
        $this->assertStringContainsString('aria-haspopup="listbox"', $html);
        $this->assertStringContainsString('aria-controls="select-plan-listbox"', $html);
        $this->assertStringContainsString('role="listbox"', $html);
        $this->assertStringContainsString('x-bind:aria-activedescendant', $html);
        $this->assertMatchesRegularExpression('/<select[^>]*name="plan"[^>]*>/', $html);
        $this->assertMatchesRegularExpression('/<select[^>]*aria-hidden="true"/', $html);
        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('<label for="select-plan"', $html);
    }

    public function test_date_picker_opens_a_calendar_and_posts_the_value(): void
    {
        $html = Blade::render('<x-ui.date-picker name="start" label="Start" value="2026-08-07" :required="true" />');

        $this->assertStringContainsString('data-slot="calendar"', $html);
        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
        $this->assertStringContainsString('x-on:calendar-select.stop', $html);
        $this->assertMatchesRegularExpression('/<input[^>]*name="start"/', $html);
        $this->assertStringContainsString('value="2026-08-07"', $html);
        $this->assertStringNotContainsString('type="date"', $html);
    }

    public function test_dropdown_menu_exposes_menu_semantics_and_keyboard_support(): void
    {
        $html = Blade::render(
            '<x-ui.dropdown-menu><x-slot:trigger>Open</x-slot:trigger><x-ui.dropdown-menu-item shortcut="Ctrl+P">Profile</x-ui.dropdown-menu-item><x-ui.dropdown-menu-separator /><x-ui.dropdown-menu-item variant="destructive" :disabled="true">Delete</x-ui.dropdown-menu-item></x-ui.dropdown-menu>'
        );

        $this->assertStringContainsString('aria-haspopup="menu"', $html);
        $this->assertStringContainsString('role="menu"', $html);
        $this->assertSame(2, substr_count($html, 'role="menuitem"'));
        $this->assertStringContainsString('aria-disabled="true"', $html);
        $this->assertStringContainsString('x-on:keydown.arrow-down.prevent', $html);
        $this->assertStringContainsString('role="separator"', $html);
        $this->assertStringContainsString('Ctrl+P', $html);
    }

    public function test_notification_component_exposes_live_and_dismiss_contract(): void
    {
        $this->app->setLocale('en');

        $html = Blade::render(
            '<x-ui.notification title="Saved" message="Your changes are ready." :unread="true" :dismissible="true" />'
        );

        $this->assertStringContainsString('role="status"', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringContainsString('aria-label="Dismiss"', $html);
        $this->assertStringContainsString('x-on:click="show = false"', $html);
    }

    public function test_form_components_expose_explicit_disabled_and_readonly_contracts(): void
    {
        $html = Blade::render(
            '<x-ui.input name="profile" disabled readonly /><x-ui.select name="plan" disabled><option>Free</option></x-ui.select><x-ui.textarea name="notes" disabled />'
        );

        $this->assertStringContainsString('name="profile"', $html);
        $this->assertStringContainsString('readonly', $html);
        $this->assertStringContainsString('id="select-plan"', $html);
        $this->assertStringContainsString('id="textarea-notes"', $html);
        $this->assertGreaterThanOrEqual(3, substr_count($html, 'disabled'));
        $this->assertStringContainsString('disabled:cursor-not-allowed', $html);
    }
}
