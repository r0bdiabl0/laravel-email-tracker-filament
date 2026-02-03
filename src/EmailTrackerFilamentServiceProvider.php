<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament;

use R0bdiabl0\EmailTrackerFilament\Services\Stats;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class EmailTrackerFilamentServiceProvider extends PackageServiceProvider
{
    public static string $name = 'email-tracker-filament';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Stats::class, fn () => new Stats());
    }
}
