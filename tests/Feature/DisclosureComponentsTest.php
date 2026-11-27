<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Korwlik23\UiKit\Tests\TestCase;

class DisclosureComponentsTest extends TestCase
{
    private const COMPONENTS = [
        'accordion',
        'collapsible',
        'tabs',
        'alert-dialog',
        'sheet',
        'popover',
        'hover-card',
        'pagination',
    ];

    public function test_component_showcase_renders_every_disclosure_component(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        foreach (self::COMPONENTS as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_component_showcase_exposes_disclosure_accessibility_contracts(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('data-slot="accordion-trigger"', false)
            ->assertSee('role="region"', false)
            ->assertSee('role="tablist"', false)
            ->assertSee('role="tab"', false)
            ->assertSee('x-bind:aria-selected', false)
            ->assertSee('role="tabpanel"', false)
            ->assertSee('role="alertdialog"', false)
            ->assertSee('aria-haspopup="dialog"', false)
            ->assertSee('aria-expanded', false)
            ->assertSee('aria-controls', false)
            ->assertSee('role="navigation"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-slot="pagination-ellipsis"', false)
            ->assertSee('data-side="top"', false);
    }

    public function test_showcase_pagination_demo_renders_previous_next_pages_and_ellipsis(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        $response->assertSee('?page=2', false)
            ->assertSee('?page=4', false)
            ->assertSee('?page=12', false);

        $this->assertStringNotContainsString('?page=5', $response->getContent());
    }

    public function test_accordion_root_declares_single_and_multiple_selection_state(): void
    {
        $single = Blade::render(
            '<x-ui.accordion type="single" collapsible value="a"><x-ui.accordion-item value="a"><x-ui.accordion-trigger>A</x-ui.accordion-trigger><x-ui.accordion-content>B</x-ui.accordion-content></x-ui.accordion-item></x-ui.accordion>'
        );

        $this->assertStringContainsString('multiple: false', $single);
        $this->assertStringContainsString('collapsible: true', $single);
        $this->assertMatchesRegularExpression('/values:\s*\[(&quot;|")a(&quot;|")\]/', $single);
        $this->assertStringContainsString('aria-controls', $single);
        $this->assertStringContainsString('focusTrigger($event)', $single);
        $this->assertStringContainsString('ArrowDown', $single);
        $this->assertStringContainsString('role="region"', $single);

        $multiple = Blade::render('<x-ui.accordion type="multiple"><x-ui.accordion-item value="a"></x-ui.accordion-item></x-ui.accordion>');

        $this->assertStringContainsString('multiple: true', $multiple);
    }

    public function test_collapsible_wires_trigger_and_content_to_the_same_state(): void
    {
        $html = Blade::render(
            '<x-ui.collapsible><x-ui.collapsible-trigger>Toggle</x-ui.collapsible-trigger><x-ui.collapsible-content>Body</x-ui.collapsible-content></x-ui.collapsible>'
        );

        $this->assertStringContainsString('open = !open', $html);
        $this->assertStringContainsString('aria-expanded', $html);
        $this->assertStringContainsString('aria-controls', $html);
        $this->assertStringContainsString('x-show="open"', $html);
    }

    public function test_tabs_expose_tablist_roles_roving_focus_and_default_value(): void
    {
        $html = Blade::render(
            '<x-ui.tabs default-value="account"><x-ui.tabs-list><x-ui.tabs-trigger value="account">A</x-ui.tabs-trigger><x-ui.tabs-trigger value="password">B</x-ui.tabs-trigger></x-ui.tabs-list><x-ui.tabs-content value="account">A body</x-ui.tabs-content></x-ui.tabs>'
        );

        $this->assertMatchesRegularExpression('/value:\s*(&quot;|")account(&quot;|")/', $html);
        $this->assertStringContainsString('role="tablist"', $html);
        $this->assertStringContainsString('role="tab"', $html);
        $this->assertStringContainsString('role="tabpanel"', $html);
        $this->assertStringContainsString('aria-selected', $html);
        $this->assertStringContainsString('tabindex', $html);
        $this->assertStringContainsString('ArrowRight', $html);
        $this->assertStringContainsString('move($event)', $html);
    }

    public function test_alert_dialog_is_a_non_dismissible_alertdialog(): void
    {
        $html = Blade::render(
            '<x-ui.alert-dialog id="confirm-delete"><x-slot:title>Sure?</x-slot:title><x-slot:description>Cannot undo.</x-slot:description><x-slot:footer><button type="button" data-alert-cancel>Cancel</button></x-slot:footer></x-ui.alert-dialog>'
        );

        $this->assertStringContainsString('role="alertdialog"', $html);
        $this->assertStringContainsString('aria-modal="true"', $html);
        $this->assertStringContainsString('aria-labelledby="confirm-delete-title"', $html);
        $this->assertStringContainsString('aria-describedby="confirm-delete-description"', $html);
        $this->assertStringContainsString('[data-alert-cancel]', $html);
        $this->assertStringContainsString('x-on:open-alert-dialog.window', $html);
        $this->assertStringContainsString('x-on:close-alert-dialog.window', $html);
        $this->assertStringContainsString('x-on:keydown="trapFocus($event)"', $html);
        $this->assertStringNotContainsString('click.self', $html);
    }

    public function test_sheet_supports_every_side_and_the_shared_window_events(): void
    {
        $html = Blade::render('<x-ui.sheet id="side-sheet" side="left"><p>Body</p></x-ui.sheet>');

        $this->assertStringContainsString('data-side="left"', $html);
        $this->assertStringContainsString('-translate-x-full', $html);
        $this->assertStringContainsString('x-on:open-sheet.window', $html);
        $this->assertStringContainsString('x-on:close-sheet.window', $html);
        $this->assertStringContainsString('x-on:click.self="closeSheet()"', $html);
        $this->assertStringContainsString('x-on:keydown="trapFocus($event)"', $html);
        $this->assertStringContainsString('role="dialog"', $html);

        $top = Blade::render('<x-ui.sheet side="top"></x-ui.sheet>');
        $this->assertStringContainsString('inset-x-0 top-0', $top);
    }

    public function test_popover_toggles_and_closes_on_outside_click_and_escape(): void
    {
        $html = Blade::render('<x-ui.popover align="end" side="top">Panel</x-ui.popover>');

        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
        $this->assertStringContainsString('aria-expanded', $html);
        $this->assertStringContainsString('open = !open', $html);
        $this->assertStringContainsString('x-on:click.outside="open = false"', $html);
        $this->assertStringContainsString('x-on:keydown.escape', $html);
        $this->assertStringContainsString('bottom-full mb-2', $html);
        $this->assertStringContainsString('right-0', $html);
    }

    public function test_hover_card_opens_on_hover_and_focus_with_configurable_delays(): void
    {
        $html = Blade::render('<x-ui.hover-card>Card</x-ui.hover-card>');

        $this->assertStringContainsString('show(700)', $html);
        $this->assertStringContainsString('hide(300)', $html);
        $this->assertStringContainsString('x-on:mouseenter', $html);
        $this->assertStringContainsString('x-on:focusin="show(0)"', $html);
        $this->assertStringContainsString('aria-describedby', $html);

        $custom = Blade::render('<x-ui.hover-card :open-delay="100" :close-delay="50">Card</x-ui.hover-card>');

        $this->assertStringContainsString('show(100)', $custom);
        $this->assertStringContainsString('hide(50)', $custom);
    }

    public function test_pagination_renders_laravel_paginator_links_with_current_page_and_ellipsis(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 10), 120, 10, 3, ['path' => '/ui-component']);

        $html = Blade::render('<x-ui.pagination :paginator="$paginator" />', ['paginator' => $paginator]);

        $this->assertStringContainsString('role="navigation"', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
        $this->assertStringContainsString('data-slot="pagination-ellipsis"', $html);
        $this->assertStringContainsString('?page=2', $html);
        $this->assertStringContainsString('?page=4', $html);
        $this->assertStringContainsString('?page=12', $html);
        $this->assertStringNotContainsString('?page=5', $html);
    }

    public function test_pagination_disables_previous_on_the_first_page(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 10), 120, 10, 1, ['path' => '/ui-component']);

        $html = Blade::render('<x-ui.pagination :paginator="$paginator" />', ['paginator' => $paginator]);

        $this->assertStringContainsString('aria-disabled="true"', $html);
        $this->assertStringContainsString('?page=2', $html);
    }

    public function test_manual_pagination_slots_render_without_a_paginator(): void
    {
        $html = Blade::render(
            '<x-ui.pagination><x-ui.pagination-content><x-ui.pagination-item><x-ui.pagination-link href="/a" :active="true">1</x-ui.pagination-link></x-ui.pagination-item></x-ui.pagination-content></x-ui.pagination>'
        );

        $this->assertStringContainsString('data-slot="pagination-content"', $html);
        $this->assertStringContainsString('data-slot="pagination-item"', $html);
        $this->assertStringContainsString('href="/a"', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
    }
}
