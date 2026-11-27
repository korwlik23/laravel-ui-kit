<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Korwlik23\UiKit\Tests\TestCase;

class MenusComponentsTest extends TestCase
{
    public function test_menus_showcase_exposes_every_menu_component(): void
    {
        $response = $this->get('/ui-component');

        foreach ([
            'command',
            'combobox',
            'calendar',
            'context-menu',
            'menubar',
            'navigation-menu',
        ] as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_command_exposes_listbox_combobox_and_active_descendant_contract(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.command><x-ui.command-input /><x-ui.command-list><x-ui.command-empty /><x-ui.command-group heading="Suggestions"><x-ui.command-item value="calendar">Calendar</x-ui.command-item></x-ui.command-group></x-ui.command-list></x-ui.command>'
        );

        $this->assertStringContainsString('data-slot="command"', $html);
        $this->assertStringContainsString('role="combobox"', $html);
        $this->assertStringContainsString('role="listbox"', $html);
        $this->assertStringContainsString('role="option"', $html);
        $this->assertStringContainsString('role="group"', $html);
        $this->assertStringContainsString('x-on:input="filter($event.target.value)"', $html);
        $this->assertStringContainsString('x-on:keydown="keydown($event)"', $html);
        $this->assertStringContainsString('data-value="calendar"', $html);
    }

    public function test_command_dialog_wires_the_shortcut_and_open_event(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render('<x-ui.command-dialog id="palette"><x-ui.command-input /></x-ui.command-dialog>');

        $this->assertStringContainsString('data-slot="command-dialog"', $html);
        $this->assertStringContainsString('x-on:open-command.window="open()"', $html);
        $this->assertStringContainsString('event.key.toLowerCase()', $html);
        $this->assertStringContainsString('role="dialog"', $html);
        $this->assertStringContainsString('x-on:command-select=', $html);
    }

    public function test_combobox_exposes_combobox_listbox_and_expanded_contract(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.combobox name="plan" :options="[\'free\' => \'Free\', \'pro\' => \'Pro\']" value="pro" />'
        );

        $this->assertStringContainsString('role="combobox"', $html);
        $this->assertStringContainsString('aria-haspopup="listbox"', $html);
        $this->assertStringContainsString('x-bind:aria-expanded="open"', $html);
        $this->assertStringContainsString('role="listbox"', $html);
        $this->assertStringContainsString('role="option"', $html);
        $this->assertStringContainsString('type="hidden" name="plan"', $html);
        $this->assertStringContainsString('data-value="pro"', $html);
    }

    public function test_calendar_exposes_grid_contract_and_range_inputs(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.calendar name="stay" mode="range" value="2026-11-10" end="2026-11-18" />'
        );

        $this->assertStringContainsString('role="grid"', $html);
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_calendar').'"', $html);
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_previous_month').'"', $html);
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_next_month').'"', $html);
        $this->assertStringContainsString('x-on:keydown="keydown($event)"', $html);
        $this->assertStringContainsString('name="stay[start]"', $html);
        $this->assertStringContainsString('name="stay[end]"', $html);
        $this->assertStringContainsString('role="gridcell"', $html);
        $this->assertStringContainsString('2026-11-10', $html);
    }

    public function test_context_menu_opens_on_contextmenu_and_shift_f10_with_menu_roles(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.context-menu><x-slot:trigger>Area</x-slot:trigger><x-ui.context-menu-item>Back</x-ui.context-menu-item><x-ui.context-menu-separator /><x-ui.context-menu-label>Actions</x-ui.context-menu-label></x-ui.context-menu>'
        );

        $this->assertStringContainsString('data-slot="context-menu"', $html);
        $this->assertStringContainsString('x-on:contextmenu.prevent="openAt($event)"', $html);
        $this->assertStringContainsString("\$event.key === 'F10' && \$event.shiftKey", $html);
        $this->assertStringContainsString('role="menu"', $html);
        $this->assertStringContainsString('role="menuitem"', $html);
        $this->assertStringContainsString('role="separator"', $html);
        $this->assertStringContainsString('x-on:click.outside="close()"', $html);
    }

    public function test_menubar_exposes_menubar_and_menu_roles(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.menubar><x-ui.menubar-menu><x-ui.menubar-trigger name="file">File</x-ui.menubar-trigger><x-ui.menubar-content name="file"><x-ui.menubar-item>New tab<x-ui.menubar-shortcut>Ctrl+T</x-ui.menubar-shortcut></x-ui.menubar-item><x-ui.menubar-separator /></x-ui.menubar-content></x-ui.menubar-menu></x-ui.menubar>'
        );

        $this->assertStringContainsString('role="menubar"', $html);
        $this->assertStringContainsString('data-menubar-trigger', $html);
        $this->assertStringContainsString('aria-haspopup="menu"', $html);
        $this->assertStringContainsString('role="menu"', $html);
        $this->assertStringContainsString('role="menuitem"', $html);
        $this->assertStringContainsString('role="separator"', $html);
        $this->assertStringContainsString("x-bind:aria-expanded=\"current === 'file'\"", $html);
    }

    public function test_navigation_menu_exposes_nav_landmark_and_expanded_panels(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render(
            '<x-ui.navigation-menu><x-ui.navigation-menu-item><x-ui.navigation-menu-trigger name="start">Start</x-ui.navigation-menu-trigger><x-ui.navigation-menu-content name="start"><x-ui.navigation-menu-link href="#intro" :active="true">Intro</x-ui.navigation-menu-link></x-ui.navigation-menu-content></x-ui.navigation-menu-item></x-ui.navigation-menu>'
        );

        $this->assertStringContainsString('<nav', $html);
        $this->assertStringContainsString('aria-label="'.__('ui-kit::ui.ui_nav_main').'"', $html);
        $this->assertStringContainsString('aria-expanded', $html);
        $this->assertStringContainsString('aria-controls="nav-start"', $html);
        $this->assertStringContainsString('id="nav-start"', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
        $this->assertStringContainsString('x-on:keydown.escape.window="close()"', $html);
    }
}
