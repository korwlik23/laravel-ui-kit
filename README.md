# laravel-ui-kit

Shared UI for the `laravel-starter` family of apps: shadcn/ui-style Blade components, app/public
layouts, theme tokens (CSS) and layout behaviour (JS). Fix or restyle something once here, then
`composer update` each app.

Stack: Laravel 12/13 · Blade · Tailwind CSS v4 · Alpine.js 3.

## What's inside

| Path | Contents |
|------|----------|
| `resources/views/components/ui/*` | 170+ components: `<x-ui.button>`, `<x-ui.dialog>`, `<x-ui.data-table>` … |
| `resources/views/components/*` | `<x-icon>`, `<x-page-loader>`, `<x-sidebar-link>`, `<x-sidebar-group>` |
| `resources/views/layouts/*` | `ui-kit::layouts.base`, `ui-kit::layouts.app`, `ui-kit::layouts.public` |
| `resources/views/showcase/*` | Component showcase page (`ui-kit::showcase.index`) |
| `resources/css/ui-kit.css` | shadcn tokens (light/dark), large-text mode, mobile-card tables |
| `resources/js/ui-kit.js` | dark mode, large text, mobile sidebar, sidebar groups, table labels |
| `lang/{en,th,ja,zh}/` | `ui.php` (component strings), `showcase.php` (showcase demo text) |

## Install in an app

```bash
composer config repositories.ui-kit vcs https://github.com/korwlik23/laravel-ui-kit
composer require korwlik23/laravel-ui-kit:^0.2
```

The service provider is auto-discovered.

**`resources/css/app.css`**

```css
@import 'tailwindcss';
@import '../../vendor/korwlik23/laravel-ui-kit/resources/css/ui-kit.css';

@source '../**/*.blade.php';
@source '../**/*.js';
```

**`resources/js/app.js`**

```js
import Alpine from 'alpinejs';
import '../../vendor/korwlik23/laravel-ui-kit/resources/js/ui-kit.js';

window.Alpine = Alpine;
Alpine.start();
```

**Docker:** Tailwind reads the kit's Blade files from `vendor/`, so `npm run build` must run after
`composer install` (copy `vendor/korwlik23/laravel-ui-kit` into the assets stage).

## Layouts

The app keeps a thin `resources/views/layouts/app.blade.php` that fills in its own menu:

```blade
@extends('ui-kit::layouts.app')

@section('sidebar-nav')
    <x-sidebar-link :href="route('dashboard')" icon="dashboard" :active="request()->routeIs('dashboard')">
        {{ __('messages.dashboard') }}
    </x-sidebar-link>
@endsection

@section('sidebar-footer')
    @include('partials.sidebar-user')
@endsection
```

Pages are unchanged: `@extends('layouts.app')` + `@section('content')` / `@section('page-title')`.

| Layout | Sections the app/page fills |
|--------|-----------------------------|
| `layouts.base` | `title`, `html-attributes` (block form only), `body-class`, `body`; stacks `head`, `scripts` |
| `layouts.app` | `sidebar-nav`, `sidebar-footer`, `sidebar-brand`, `topbar-actions`, `banners`, `page-title`, `content` |
| `layouts.public` | `meta_description`, `nav-actions`, `body`, `footer` |

Session flashes `success` / `error` / `warning` are shown above `content` automatically.

## Configuration

`php artisan vendor:publish --tag=ui-kit-config` → `config/ui-kit.php`:

| Key | Default | Purpose |
|-----|---------|---------|
| `vite` | `['resources/css/app.css', 'resources/js/app.js']` | `@vite()` entry points |
| `brand.name` / `brand.initials` / `brand.home_url` | app name / `LS` / `/dashboard` | `$globalSystemSettings['brand_name' \| 'logo_path']` override these |
| `locales`, `locale_url` | th/en/zh/ja, `/lang/{locale}` | top-bar language switcher (empty = hidden) |
| `logout_url` | `/logout` | top-bar logout form (null = hidden) |
| `table.mobile_cards` | `false` | default for `<x-ui.table :mobile-cards>` |

## Overriding in one app

- **Component:** create `resources/views/components/ui/<name>.blade.php` in the app — Laravel uses
  the app's file before the kit's.
- **Layout/partial:** `php artisan vendor:publish --tag=ui-kit-views`, keep only the files you change.
- **Strings:** `lang/vendor/ui-kit/{locale}/ui.php` in the app.

Prefer fixing things here so every app gets the fix.

## Releasing a change

```bash
vendor/bin/phpunit                       # in this repo
git tag v0.1.1 && git push origin main --tags
# in each app, on a branch:
composer update korwlik23/laravel-ui-kit && npm run build && php artisan test
```

Versioning follows SemVer: a renamed/removed component, prop or section is a breaking change.

## Tests

```bash
composer install
vendor/bin/phpunit
```
