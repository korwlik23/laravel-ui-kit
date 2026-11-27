<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Korwlik23\UiKit\Tests\TestCase;

class DataComponentsTest extends TestCase
{
    public function test_showcase_exposes_the_data_components(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        foreach (['data-table', 'carousel', 'resizable', 'chart'] as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_showcase_exposes_the_data_component_accessibility_contract(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('role="region"', false)
            ->assertSee('aria-roledescription=', false)
            ->assertSee('x-bind:aria-sort="ariaSort(', false)
            ->assertSee('role="separator"', false)
            ->assertSee('x-bind:aria-valuenow="valueOf($el)"', false)
            ->assertSee('role="img"', false)
            ->assertSee('class="sr-only"', false)
            ->assertSee('data-slot="chart-table"', false);
    }

    public function test_data_table_renders_sortable_selectable_and_searchable_markup(): void
    {
        $html = Blade::render(
            '<x-ui.data-table :columns="$columns" :rows="$rows" :searchable="true" :selectable="true" :page-size="2" />',
            [
                'columns' => [
                    ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                    ['key' => 'amount', 'label' => 'Amount', 'sortable' => true, 'align' => 'right'],
                ],
                'rows' => [
                    ['name' => 'Ada', 'amount' => 10],
                    ['name' => 'Grace', 'amount' => 30],
                    ['name' => 'Linus', 'amount' => 20],
                ],
            ]
        );

        $this->assertSame(3, substr_count($html, 'data-row="1"'));
        $this->assertStringContainsString('data-slot="data-table-toolbar"', $html);
        $this->assertStringContainsString('data-slot="data-table-footer"', $html);
        $this->assertStringContainsString('type="search"', $html);
        $this->assertStringContainsString('x-bind:checked="allSelected()"', $html);
        $this->assertStringContainsString('x-bind:aria-sort=', $html);
        $this->assertStringContainsString('data-empty-row="1"', $html);
        $this->assertStringContainsString('data-sort="', $html);
        $this->assertStringContainsString('data-search="ada 10"', $html);
    }

    public function test_data_table_without_features_omits_toolbar_and_checkboxes(): void
    {
        $html = Blade::render(
            '<x-ui.data-table :columns="$columns" :rows="$rows" />',
            [
                'columns' => [['key' => 'name', 'label' => 'Name']],
                'rows' => [['name' => 'Ada']],
            ]
        );

        $this->assertStringNotContainsString('data-slot="data-table-toolbar"', $html);
        $this->assertStringNotContainsString('type="checkbox"', $html);
        $this->assertStringNotContainsString('aria-sort', $html);
    }

    public function test_carousel_renders_region_track_and_slides(): void
    {
        $html = Blade::render(
            '<x-ui.carousel><x-ui.carousel-item>One</x-ui.carousel-item><x-ui.carousel-item>Two</x-ui.carousel-item></x-ui.carousel>'
        );

        $this->assertStringContainsString('role="region"', $html);
        $this->assertStringContainsString('aria-roledescription="', $html);
        $this->assertStringContainsString('x-ref="track"', $html);
        $this->assertSame(2, substr_count($html, 'data-slot="carousel-item"'));
        $this->assertSame(2, substr_count($html, 'role="group"'));
    }

    public function test_vertical_carousel_uses_vertical_scroll_track(): void
    {
        $html = Blade::render('<x-ui.carousel orientation="vertical" height="12rem"><x-ui.carousel-item>One</x-ui.carousel-item></x-ui.carousel>');

        $this->assertStringContainsString('data-orientation="vertical"', $html);
        $this->assertStringContainsString('snap-y', $html);
        $this->assertStringContainsString('height: 12rem', $html);
    }

    public function test_resizable_renders_panels_and_separators_with_min_and_default_sizes(): void
    {
        $html = Blade::render(
            '<x-ui.resizable direction="horizontal"><x-ui.resizable-panel :default-size="30" :min-size="15">A</x-ui.resizable-panel><x-ui.resizable-handle :with-handle="true" /><x-ui.resizable-panel>B</x-ui.resizable-panel></x-ui.resizable>'
        );

        $this->assertStringContainsString('data-slot="resizable"', $html);
        $this->assertStringContainsString('data-orientation="horizontal"', $html);
        $this->assertStringContainsString('data-default-size="30"', $html);
        $this->assertStringContainsString('data-min-size="15"', $html);
        $this->assertStringContainsString('role="separator"', $html);
        $this->assertStringContainsString('tabindex="0"', $html);
        $this->assertStringContainsString('x-on:pointerdown="startDrag($event, $el)"', $html);
        $this->assertStringContainsString('x-on:keydown="onKey($event, $el)"', $html);
        $this->assertStringContainsString('aria-orientation', $html);
    }

    public function test_chart_bar_renders_svg_with_tooltips_and_accessible_table(): void
    {
        $html = Blade::render(
            '<x-ui.chart type="bar" :data="$data" :series="$series" x="month" />',
            [
                'data' => [['month' => 'Jan', 'sales' => 120], ['month' => 'Feb', 'sales' => 180]],
                'series' => [['key' => 'sales', 'label' => 'Sales', 'color' => 'chart-1']],
            ]
        );

        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('role="img"', $html);
        $this->assertStringContainsString('aria-label="', $html);
        $this->assertSame(2, substr_count($html, '<rect'));
        $this->assertSame(2, substr_count($html, '<title>'));
        $this->assertStringContainsString('stroke-border', $html);
        $this->assertStringContainsString('var(--chart-1)', $html);
        $this->assertStringContainsString('class="sr-only"', $html);
        $this->assertStringContainsString('<th scope="row">Jan</th>', $html);
    }

    public function test_chart_line_and_area_render_paths_and_points(): void
    {
        $data = [['m' => 'Jan', 'a' => 5], ['m' => 'Feb', 'a' => 9], ['m' => 'Mar', 'a' => 7]];
        $series = [['key' => 'a', 'label' => 'A', 'color' => 'chart-2']];

        $line = Blade::render('<x-ui.chart type="line" :data="$data" :series="$series" x="m" />', compact('data', 'series'));
        $area = Blade::render('<x-ui.chart type="area" :data="$data" :series="$series" x="m" />', compact('data', 'series'));

        $this->assertSame(3, substr_count($line, '<circle'));
        $this->assertStringContainsString('data-slot="chart-line"', $line);
        $this->assertStringNotContainsString('fill-opacity="0.2"', $line);
        $this->assertStringContainsString('fill-opacity="0.2"', $area);
    }

    public function test_chart_pie_renders_one_slice_per_positive_value(): void
    {
        $html = Blade::render(
            '<x-ui.chart type="pie" :data="$data" :series="$series" x="device" />',
            [
                'data' => [['device' => 'Desktop', 'v' => 3], ['device' => 'Mobile', 'v' => 1], ['device' => 'Tablet', 'v' => 0]],
                'series' => [['key' => 'v', 'label' => 'Value']],
            ]
        );

        $this->assertStringContainsString('data-slot="chart-pie"', $html);
        $this->assertSame(2, substr_count($html, '<path d="M'));
        $this->assertStringContainsString('data-slot="chart-legend"', $html);
    }

    public function test_chart_with_no_rows_renders_the_empty_message_instead_of_svg(): void
    {
        $html = Blade::render('<x-ui.chart type="bar" :data="[]" />');

        $this->assertStringNotContainsString('<svg', $html);
        $this->assertStringContainsString(__('ui-kit::ui.no_data'), $html);
    }
}
