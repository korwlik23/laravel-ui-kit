# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [SemVer](https://semver.org/).

## [Unreleased]

## [0.2.0] — 2026-11-28

### Added
- `ui-kit.badge.variants` config: app-defined `<x-ui.badge>` variants (e.g. subscription plans).
- `active` prop on `<x-ui.dropdown-menu-item>` (highlight + `aria-current`).

## [0.1.0] — 2026-11-28

### Added
- Components extracted from laravel-starter (shadcn/ui port, 172 `x-ui.*` components) plus
  `x-icon`, `x-page-loader`, `x-sidebar-link`, `x-sidebar-group`.
- `ui-kit::layouts.base`, `ui-kit::layouts.app` and `ui-kit::layouts.public` shells with sections for
  app-specific navigation, footer, banners and actions; shared flash messages, locale switcher,
  dark-mode / large-text toggles and logout button.
- Component showcase page `ui-kit::showcase.index`.
- `resources/css/ui-kit.css` (shadcn tokens, large-text mode, mobile-card tables) and
  `resources/js/ui-kit.js` (theme toggles, mobile sidebar, sidebar groups, table cell labels).
- `<x-ui.table :mobile-cards>` with `ui-kit.table.mobile_cards` config default.
- `icon-path` prop on `x-sidebar-link` / `x-sidebar-group`, `path` prop on `x-icon`.
- Translations in `lang/{en,th,ja,zh}/ui.php` and `showcase.php`.
