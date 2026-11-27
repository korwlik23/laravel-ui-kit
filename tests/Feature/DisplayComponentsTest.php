<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Korwlik23\UiKit\Tests\TestCase;

class DisplayComponentsTest extends TestCase
{
    public function test_display_showcase_exposes_every_display_component(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        foreach ([
            'label',
            'separator',
            'kbd',
            'avatar',
            'aspect-ratio',
            'typography',
            'breadcrumb',
            'progress',
            'item',
            'scroll-area',
            'spinner',
        ] as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_display_showcase_exposes_accessible_display_contracts(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('role="separator"', false)
            ->assertSee('role="progressbar"', false)
            ->assertSee('aria-valuenow="60"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('role="region"', false)
            ->assertSee('tabindex="0"', false)
            ->assertSee('role="status"', false)
            ->assertSee('data-slot="avatar-fallback"', false);
    }

    public function test_progress_clamps_value_and_exposes_the_aria_range(): void
    {
        $html = Blade::render('<x-ui.progress :value="150" label="Upload" />');

        $this->assertStringContainsString('role="progressbar"', $html);
        $this->assertStringContainsString('aria-valuemin="0"', $html);
        $this->assertStringContainsString('aria-valuemax="100"', $html);
        $this->assertStringContainsString('aria-valuenow="100"', $html);
        $this->assertStringContainsString('aria-label="Upload"', $html);
        $this->assertStringContainsString('width: 100%', $html);
    }

    public function test_breadcrumb_marks_only_the_current_item_with_aria_current(): void
    {
        $html = Blade::render(
            '<x-ui.breadcrumb label="Trail"><x-ui.breadcrumb-item href="/">Home</x-ui.breadcrumb-item><x-ui.breadcrumb-separator /><x-ui.breadcrumb-item :current="true">Page</x-ui.breadcrumb-item></x-ui.breadcrumb>'
        );

        $this->assertStringContainsString('<nav', $html);
        $this->assertStringContainsString('aria-label="Trail"', $html);
        $this->assertStringContainsString('role="presentation"', $html);
        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
    }

    public function test_avatar_renders_initials_fallback_and_optional_image(): void
    {
        $fallback = Blade::render('<x-ui.avatar fallback="Jane Doe" />');
        $this->assertStringContainsString('>JD<', $fallback);
        $this->assertStringNotContainsString('<img', $fallback);

        $image = Blade::render('<x-ui.avatar src="/avatar.png" alt="Jane" fallback="Jane Doe" />');
        $this->assertStringContainsString('<img', $image);
        $this->assertStringContainsString('src="/avatar.png"', $image);
        $this->assertStringContainsString('x-on:error="failed = true"', $image);
    }

    public function test_avatar_group_shows_overflow_count(): void
    {
        $html = Blade::render('<x-ui.avatar-group :count="3"><x-ui.avatar fallback="A B" /></x-ui.avatar-group>');

        $this->assertStringContainsString('data-slot="avatar-group"', $html);
        $this->assertStringContainsString('+3', $html);
    }

    public function test_separator_is_decorative_only_when_requested(): void
    {
        $this->assertStringContainsString('role="separator"', Blade::render('<x-ui.separator />'));
        $this->assertStringContainsString('role="none"', Blade::render('<x-ui.separator :decorative="true" />'));
    }

    public function test_scroll_area_is_a_labelled_keyboard_focusable_region(): void
    {
        $html = Blade::render('<x-ui.scroll-area label="Release"><p>Body</p></x-ui.scroll-area>');

        $this->assertStringContainsString('role="region"', $html);
        $this->assertStringContainsString('tabindex="0"', $html);
        $this->assertStringContainsString('aria-label="Release"', $html);
        $this->assertStringContainsString('overflow-y-auto', $html);
    }

    public function test_spinner_is_a_labelled_status_indicator(): void
    {
        $html = Blade::render('<x-ui.spinner label="Saving" />');

        $this->assertStringContainsString('role="status"', $html);
        $this->assertStringContainsString('aria-label="Saving"', $html);
        $this->assertStringContainsString('animate-spin', $html);
    }

    public function test_typography_renders_the_requested_element(): void
    {
        $this->assertStringContainsString('<h2 ', Blade::render('<x-ui.typography as="h2">Title</x-ui.typography>'));
        $this->assertStringContainsString('<ul ', Blade::render('<x-ui.typography as="list"><li>One</li></x-ui.typography>'));
        $this->assertStringContainsString('<code ', Blade::render('<x-ui.typography as="inline-code">x</x-ui.typography>'));
    }
}
