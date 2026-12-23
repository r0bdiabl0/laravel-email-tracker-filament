# Upgrading from 1.x to 2.x

Version 2 requires Filament 4 or 5 and Laravel 12 or 13 (both tested in CI; Laravel 11 is end of life and Composer blocks it because of its security advisories). Use PHP 8.2 or later, or PHP 8.3 or later with Laravel 13. If your application must stay on Filament 3, continue using the 1.x release line.

Before you upgrade: Composer 2.9 blocks every Filament 4 and 5 install until Filament accepts openspout 5.16.1 or newer (advisory PKSA-fzw3-cjhk-3239, a memory exhaustion bug in the ODS and XLSX readers). If you don't import spreadsheets, you can add the advisory to your application's own `composer.json` first:

```json
"config": {
    "audit": {
        "ignore": {
            "PKSA-fzw3-cjhk-3239": "openspout ODS/XLSX reader DoS; no Filament-compatible fix yet"
        }
    }
}
```

The exception in this plugin's `composer.json` applies only to the plugin's own development installs, not to your application.

1. Follow the [Filament 4](https://filamentphp.com/docs/4.x/upgrade-guide) or [Filament 5](https://filamentphp.com/docs/5.x/upgrade-guide) upgrade guide for your application.
2. Update Filament, the plugin, and the core tracker in the same Composer command. For Filament 5, run:

   ```bash
   composer require 'filament/filament:^5.0' 'r0bdiabl0/laravel-email-tracker-filament:^2.0' 'r0bdiabl0/laravel-email-tracker:^1.7' --with-all-dependencies
   ```

   For Filament 4, use `filament/filament:^4.0` in the same command.

3. Keep `EmailTrackerFilamentPlugin::make()` in your Filament panel provider. Keep any custom model classes under `models` in `config/email-tracker.php`. The resources use those classes through the core model resolver.
4. If you subclass the plugin's resources, dashboard, or widgets, update your overrides to match the Filament 4/5 signatures. Resource forms use `Filament\Schemas\Schema`, record actions use `Filament\Actions`, and navigation group and icon properties accept enums. The chart heading and widget polling intervals use instance properties.

Use the [resource table callback](README.md#customizing-resource-tables) to add or replace columns and filters from your panel provider.
