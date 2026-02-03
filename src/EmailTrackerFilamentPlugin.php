<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use R0bdiabl0\EmailTrackerFilament\Filament\Pages\EmailTrackerDashboard;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailComplaintResource;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailStatsOverview;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailDeliveryChart;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\RecentActivityWidget;

class EmailTrackerFilamentPlugin implements Plugin
{
    protected bool $hasResources = true;

    protected bool $hasWidgets = true;

    protected bool $hasDashboard = true;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'email-tracker';
    }

    public function resources(bool $condition = true): static
    {
        $this->hasResources = $condition;

        return $this;
    }

    public function widgets(bool $condition = true): static
    {
        $this->hasWidgets = $condition;

        return $this;
    }

    public function dashboard(bool $condition = true): static
    {
        $this->hasDashboard = $condition;

        return $this;
    }

    public function hasResources(): bool
    {
        return $this->hasResources;
    }

    public function hasWidgets(): bool
    {
        return $this->hasWidgets;
    }

    public function hasDashboard(): bool
    {
        return $this->hasDashboard;
    }

    public function register(Panel $panel): void
    {
        if ($this->hasResources()) {
            $panel->resources([
                SentEmailResource::class,
                EmailBounceResource::class,
                EmailComplaintResource::class,
            ]);
        }

        if ($this->hasWidgets()) {
            $panel->widgets([
                EmailStatsOverview::class,
                EmailDeliveryChart::class,
                RecentActivityWidget::class,
            ]);
        }

        if ($this->hasDashboard()) {
            $panel->pages([
                EmailTrackerDashboard::class,
            ]);
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
