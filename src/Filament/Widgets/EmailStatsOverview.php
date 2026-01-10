<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use R0bdiabl0\EmailTrackerFilament\Services\Stats;

class EmailStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $stats = app(Stats::class)->getSummary();

        return [
            Stat::make('Emails Sent', number_format($stats['total_sent']))
                ->description('Last ' . config('email-tracker-filament.default_days', 30) . ' days')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('primary'),

            Stat::make('Delivered', number_format($stats['total_delivered']))
                ->description($stats['delivery_rate'] . '% delivery rate')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Bounced', number_format($stats['total_bounced']))
                ->description($stats['bounce_rate'] . '% bounce rate')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($stats['bounce_rate'] > 5 ? 'danger' : ($stats['bounce_rate'] > 2 ? 'warning' : 'gray')),

            Stat::make('Complaints', number_format($stats['total_complained']))
                ->description($stats['complaint_rate'] . '% complaint rate')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($stats['complaint_rate'] > 0.1 ? 'danger' : 'gray'),

            Stat::make('Opens', number_format($stats['total_opened']))
                ->description($stats['open_rate'] . '% open rate')
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('Health Score', $this->getHealthScore($stats))
                ->description($this->getHealthDescription($stats))
                ->descriptionIcon('heroicon-m-heart')
                ->color($this->getHealthColor($stats)),
        ];
    }

    protected function getHealthScore(array $stats): string
    {
        $score = app(Stats::class)->getHealthScore();

        return $score . '/100';
    }

    protected function getHealthDescription(array $stats): string
    {
        $score = app(Stats::class)->getHealthScore();

        return match (true) {
            $score >= 90 => 'Excellent',
            $score >= 75 => 'Good',
            $score >= 50 => 'Needs attention',
            default => 'Critical',
        };
    }

    protected function getHealthColor(array $stats): string
    {
        $score = app(Stats::class)->getHealthScore();

        return match (true) {
            $score >= 90 => 'success',
            $score >= 75 => 'info',
            $score >= 50 => 'warning',
            default => 'danger',
        };
    }
}
