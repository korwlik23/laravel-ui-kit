# AGENTS.md — laravel-ui-kit

This package is the single source of UI for **laravel-starter** and **laravel-starter-saas**.
Every change here ships to both apps, so treat it as a public library.

- Read `README.md` first (sections, config keys, override rules).
- Fix or extend the existing component; never add a second component that does the same job.
- Keep the shadcn/ui look: theme tokens (`bg-primary`, `bg-muted`, `border-border` …) only, light + dark mode,
  keyboard/ARIA behaviour as in the showcase.
- No app-specific logic (tenants, plans, permissions, routes). Apps pass that in through layout
  sections, props or `config/ui-kit.php`.
- UI strings use `__('ui-kit::ui.*')`, added to all of `lang/{en,th,ja,zh}`.
- SemVer: renaming/removing a component, prop, section or config key is a breaking change → new minor
  while `0.x`, noted under "Changed"/"Removed" in `CHANGELOG.md`.
- Every change: add/update a test in `tests/Feature`, run `vendor/bin/phpunit`, update `CHANGELOG.md`,
  add the component to the showcase if new.
- Release: tag `vX.Y.Z`, push the tag, then in each app on a branch:
  `composer update korwlik23/laravel-ui-kit && npm run build && php artisan test`.
