# Changelog

## v2.0.0

### Breaking: requires Filament 4+

- Use the 1.x release line if your application needs Filament 3.
- Require `r0bdiabl0/laravel-email-tracker` ^1.7.

### Changes

- Fix runtime compatibility for resource pages, the dashboard, and widgets on Filament 4 and 5 for supported Laravel 11, 12, and 13 versions.
- Customize resource columns and filters per panel with `configureResourceTable()`.
- Cover the core package's configured models and panel rendering in PHPUnit.
