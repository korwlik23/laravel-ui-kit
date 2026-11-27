<?php

namespace Korwlik23\UiKit\Tests;

use Illuminate\Support\Facades\Route;
use Korwlik23\UiKit\UiKitServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [UiKitServiceProvider::class];
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Layouts call @vite(); tests render without a built manifest.
        $this->withoutVite();
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));
    }

    protected function defineRoutes($router): void
    {
        Route::view('/ui-component', 'ui-kit::showcase.index');
    }

    protected static function kitPath(string $path = ''): string
    {
        return dirname(__DIR__).($path === '' ? '' : '/'.$path);
    }
}
