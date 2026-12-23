<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Pages;

use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Panel;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailDeliveryChart;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailStatsOverview;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\RecentActivityWidget;
use UnitEnum;

class EmailTrackerDashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'Email Tracker';

    protected static ?int $navigationSort = 0;

    public static function getSlug(?Panel $panel = null): string
    {
        return trim(config('email-tracker-filament.dashboard.path', 'email-tracker'), '/');
    }

    public static function getRoutePath(Panel $panel): string
    {
        return '/'.static::getSlug($panel);
    }

    public static function getNavigationLabel(): string
    {
        return config('email-tracker-filament.dashboard.title', 'Email Tracker');
    }

    public function getTitle(): string
    {
        return config('email-tracker-filament.dashboard.title', 'Email Tracker Dashboard');
    }

    public function getWidgets(): array
    {
        return [
            EmailStatsOverview::class,
            EmailDeliveryChart::class,
            RecentActivityWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 1;
    }
}
