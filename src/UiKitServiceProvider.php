<?php

namespace Korwlik23\UiKit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class UiKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ui-kit.php', 'ui-kit');
    }

    public function boot(): void
    {
        $views = __DIR__.'/../resources/views';

        // <x-ui.button>, <x-icon>, <x-sidebar-link> … resolve here. Laravel checks the app's
        // resources/views/components first, so an app file with the same name overrides the kit.
        Blade::anonymousComponentPath($views.'/components');

        // Layouts and partials: @extends('ui-kit::layouts.app') — app views in
        // resources/views/vendor/ui-kit override them.
        $this->loadViewsFrom($views, 'ui-kit');

        // __('ui-kit::ui.key') — apps override strings in lang/vendor/ui-kit/{locale}/ui.php.
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'ui-kit');

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/ui-kit.php' => config_path('ui-kit.php')], 'ui-kit-config');
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/ui-kit')], 'ui-kit-lang');
            $this->publishes([$views => resource_path('views/vendor/ui-kit')], 'ui-kit-views');
        }
    }
}
