<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;
use R0bdiabl0\EmailTrackerFilament\Services\Stats;

class EmailTrackerFilamentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/email-tracker-filament.php', 'email-tracker-filament');

        $this->app->singleton(Stats::class, fn () => new Stats());
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/email-tracker-filament.php' => config_path('email-tracker-filament.php'),
            ], 'email-tracker-filament-config');
        }
    }
}
