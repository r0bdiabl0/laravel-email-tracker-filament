<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use R0bdiabl0\EmailTrackerFilament\Services\Stats;

class EmailDeliveryChart extends ChartWidget
{
    protected static ?string $heading = 'Email Activity';

    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '60s';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = app(Stats::class)->getDailyData();

        return [
            'datasets' => [
                [
                    'label' => 'Sent',
                    'data' => $data->pluck('sent')->toArray(),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Delivered',
                    'data' => $data->pluck('delivered')->toArray(),
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Bounced',
                    'data' => $data->pluck('bounced')->toArray(),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $data->pluck('date')->map(fn ($date) => \Carbon\Carbon::parse($date)->format('M j'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
