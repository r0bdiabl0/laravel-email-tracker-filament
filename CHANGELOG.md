# Changelog

## v2.0.1

### Changed

- Composer downloads no longer include tests, CI and development config files.

## v2.0.0

### Breaking: requires Filament 4+

- Use the 1.x release line if your application needs Filament 3.
- Require `r0bdiabl0/laravel-email-tracker` ^1.7.

### Changes

- Fix runtime compatibility for resource pages, the dashboard, and widgets on Filament 4 and 5 for supported Laravel 12 and 13 versions.
- Laravel 11 is no longer tested.
- Customize resource columns and filters per panel with `configureResourceTable()`.
- Cover the core package's configured models and panel rendering in PHPUnit.
- Composer 2.9 blocks Filament installs until Filament allows openspout 5.16.1 or newer. This repository ignores advisory PKSA-fzw3-cjhk-3239 because the plugin does not read spreadsheets. Applications that don't import untrusted ODS or XLSX files can ignore it the same way; see UPGRADE.md.
