<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Korwlik23\UiKit\Tests\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class TranslationsTest extends TestCase
{
    private const LOCALES = ['en', 'th', 'ja', 'zh'];

    public function test_every_key_used_by_kit_views_exists_in_every_locale(): void
    {
        $missing = [];
        foreach ($this->usedKeys() as $group => $keys) {
            foreach (self::LOCALES as $locale) {
                $defined = require self::kitPath("lang/{$locale}/{$group}.php");
                foreach ($keys as $key => $file) {
                    if (! array_key_exists($key, $defined)) {
                        $missing[] = "{$locale}/{$group}.{$key} ({$file})";
                    }
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_locale_defines_the_same_keys(): void
    {
        foreach (['ui', 'showcase'] as $group) {
            $reference = array_keys(require self::kitPath("lang/en/{$group}.php"));
            sort($reference);
            foreach (self::LOCALES as $locale) {
                $keys = array_keys(require self::kitPath("lang/{$locale}/{$group}.php"));
                sort($keys);
                $this->assertSame($reference, $keys, "lang/{$locale}/{$group}.php differs from en");
            }
        }
    }

    public function test_translations_resolve_through_the_package_namespace(): void
    {
        app()->setLocale('th');

        $this->assertSame('ภาษา', __('ui-kit::ui.language'));
    }

    /** @return array<string, array<string, string>> group => [key => first file using it] */
    private function usedKeys(): array
    {
        $used = ['ui' => [], 'showcase' => []];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::kitPath('resources/views')));
        foreach ($files as $file) {
            if (! str_ends_with((string) $file, '.blade.php')) {
                continue;
            }
            preg_match_all("/ui-kit::(ui|showcase)\\.([A-Za-z0-9_]+)(['\"])/", (string) file_get_contents($file), $matches, PREG_SET_ORDER);
            foreach ($matches as [, $group, $key]) {
                if (str_ends_with($key, '_')) {
                    continue; // dynamic prefix such as 'ui_category_' . $category — listed below
                }
                $used[$group][$key] ??= basename((string) $file);
            }
        }
        foreach (['forms', 'overlays', 'feedback', 'layout', 'ai', 'starter'] as $category) {
            $used['showcase']["ui_category_{$category}"] = 'showcase/index.blade.php';
        }

        return $used;
    }
}
