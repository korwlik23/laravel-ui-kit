<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Korwlik23\UiKit\Tests\TestCase;

class LayoutsTest extends TestCase
{
    private string $appViews;

    protected function setUp(): void
    {
        parent::setUp();

        $this->appViews = sys_get_temp_dir().'/ui-kit-test-views-'.getmypid();
        File::ensureDirectoryExists($this->appViews.'/components/ui');
        View::addLocation($this->appViews);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->appViews);

        parent::tearDown();
    }

    private function page(string $name, string $blade): string
    {
        File::put("{$this->appViews}/{$name}.blade.php", $blade);

        return view($name)->render();
    }

    public function test_app_shell_renders_app_sections_and_built_in_controls(): void
    {
        $this->actingAs((new User)->forceFill(['name' => 'Ann']));
        session()->flash('success', 'Saved!');

        $html = $this->page('dash', <<<'BLADE'
            @extends('ui-kit::layouts.app')
            @section('page-title', 'Overview')
            @section('sidebar-nav')<x-sidebar-link href="/x" icon-path="M1 1h2" :active="true">Item</x-sidebar-link>@endsection
            @section('sidebar-footer')<p>Footer-Card</p>@endsection
            @section('topbar-actions')<a href="/extra">Extra-Action</a>@endsection
            @section('banners')<div>Billing-Banner</div>@endsection
            @section('content')<p>Body-Content</p>@endsection
            BLADE);

        $this->assertStringContainsString('id="sidebar"', $html);
        $this->assertStringContainsString('Overview', $html);
        $this->assertStringContainsString('<path d="M1 1h2"/>', $html);
        $this->assertStringContainsString('Footer-Card', $html);
        $this->assertStringContainsString('Extra-Action', $html);
        $this->assertStringContainsString('Body-Content', $html);
        $this->assertStringContainsString('Saved!', $html);
        $this->assertLessThan(strpos($html, 'Saved!'), strpos($html, 'Billing-Banner'));
        $this->assertStringContainsString('action="'.url('/logout').'"', $html);
        $this->assertStringContainsString('id="large-text-toggle"', $html);
        $this->assertStringContainsString('id="page-loading-overlay"', $html);
    }

    public function test_logout_button_is_hidden_for_guests_and_when_disabled(): void
    {
        $guestHtml = $this->page('guest', "@extends('ui-kit::layouts.app')\n@section('content')<p>x</p>@endsection");
        $this->assertStringNotContainsString('/logout', $guestHtml);

        config(['ui-kit.logout_url' => null]);
        $this->actingAs((new User)->forceFill(['name' => 'Ann']));
        $html = $this->page('nologout', "@extends('ui-kit::layouts.app')\n@section('content')<p>x</p>@endsection");
        $this->assertStringNotContainsString('/logout', $html);
    }

    public function test_locale_switcher_follows_config(): void
    {
        config(['ui-kit.locales' => ['th' => 'TH', 'en' => 'EN'], 'ui-kit.locale_url' => '/language/{locale}']);
        $html = $this->page('loc', "@extends('ui-kit::layouts.app')\n@section('content')<p>x</p>@endsection");
        $this->assertStringContainsString('data-locale-url="'.url('/language/__LOCALE__').'"', $html);
        $this->assertStringContainsString('<option value="en"', $html);

        config(['ui-kit.locales' => []]);
        $html = $this->page('noloc', "@extends('ui-kit::layouts.app')\n@section('content')<p>x</p>@endsection");
        $this->assertStringNotContainsString('data-locale-url', $html);
    }

    public function test_public_shell_renders_page_body_footer_and_meta(): void
    {
        $html = $this->page('landing', <<<'BLADE'
            @extends('ui-kit::layouts.public')
            @section('meta_description', 'Landing description')
            @section('nav-actions')<a href="/login">Login-Link</a>@endsection
            @section('body')<section>Hero-Body</section>@endsection
            @section('footer')<footer>Site-Footer</footer>@endsection
            BLADE);

        $this->assertStringContainsString('<meta name="description" content="Landing description">', $html);
        $this->assertStringContainsString('Login-Link', $html);
        $this->assertStringContainsString('Hero-Body', $html);
        $this->assertStringContainsString('Site-Footer', $html);
        $this->assertStringNotContainsString('id="large-text-toggle"', $html);
    }

    public function test_base_layout_renders_a_page_body_and_html_attributes(): void
    {
        $html = $this->page('auth', <<<'BLADE'
            @extends('ui-kit::layouts.base')
            @section('html-attributes')data-force-large-text="true"@endsection
            @section('body')<form>Login-Form</form>@endsection
            BLADE);

        $this->assertStringContainsString('data-force-large-text="true"', $html);
        $this->assertStringContainsString('Login-Form', $html);
    }

    public function test_brand_prefers_global_system_settings(): void
    {
        View::share('globalSystemSettings', ['brand_name' => 'Acme Cloud']);

        $html = $this->page('brand', "@extends('ui-kit::layouts.app')\n@section('content')<p>x</p>@endsection");

        $this->assertStringContainsString('Acme Cloud', $html);
    }

    public function test_an_app_component_overrides_the_kit_component_of_the_same_name(): void
    {
        File::put($this->appViews.'/components/ui/badge.blade.php', '<span>app-badge</span>');
        // The app's resources/views is the "components." namespace Laravel checks before kit paths.
        View::getFinder()->prependLocation($this->appViews);

        $this->assertStringContainsString('app-badge', Blade::render('<x-ui.badge>New</x-ui.badge>'));
    }

    public function test_table_mobile_cards_follows_prop_then_config(): void
    {
        $this->assertStringNotContainsString('table-responsive-cards', Blade::render('<x-ui.table>row</x-ui.table>'));
        $this->assertStringContainsString('table-responsive-cards', Blade::render('<x-ui.table :mobile-cards="true">row</x-ui.table>'));

        config(['ui-kit.table.mobile_cards' => true]);
        $this->assertStringContainsString('table-responsive-cards', Blade::render('<x-ui.table>row</x-ui.table>'));
        $this->assertStringNotContainsString('table-responsive-cards', Blade::render('<x-ui.table :mobile-cards="false">row</x-ui.table>'));
    }

    public function test_sidebar_group_accepts_an_icon_path(): void
    {
        $html = Blade::render('<x-sidebar-group id="m" label="Manage" icon-path="M2 2h4"><x-sidebar-link href="/a">A</x-sidebar-link></x-sidebar-group>');

        $this->assertStringContainsString('<path d="M2 2h4"/>', $html);
        $this->assertStringContainsString('data-sidebar-group="m"', $html);
    }

    public function test_badge_accepts_app_defined_variants_from_config(): void
    {
        config(['ui-kit.badge.variants' => ['plan-pro' => 'bg-violet-600 text-white']]);

        $html = Blade::render('<x-ui.badge variant="plan-pro" :dot="true">Pro</x-ui.badge>');

        $this->assertStringContainsString('bg-violet-600 text-white', $html);
        $this->assertStringContainsString('bg-current', $html); // unknown to $dotColors → default dot colour
        $this->assertStringContainsString('bg-primary', Blade::render('<x-ui.badge variant="nope">x</x-ui.badge>'));
    }

    public function test_dropdown_menu_item_marks_the_active_choice(): void
    {
        $active = Blade::render('<x-ui.dropdown-menu-item href="/a" :active="true">A</x-ui.dropdown-menu-item>');
        $plain = Blade::render('<x-ui.dropdown-menu-item href="/b">B</x-ui.dropdown-menu-item>');

        $this->assertStringContainsString('aria-current="true"', $active);
        $this->assertStringContainsString('bg-accent font-medium', $active);
        $this->assertStringNotContainsString('aria-current', $plain);
    }
}
