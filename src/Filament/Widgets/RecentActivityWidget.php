<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Widgets;

use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTrackerFilament\Services\Stats;

class RecentActivityWidget extends BaseWidget
{
    protected static ?string $heading = 'Recent Activity';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        // We'll use the bounce model as the base and union with others
        // For simplicity, just show recent bounces and complaints
        $bounceModel = ModelResolver::get('email_bounce');

        return $table
            ->query(
                $bounceModel::query()
                    ->orderByDesc('bounced_at')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Permanent' => 'danger',
                        'Transient' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('provider')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('bounced_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->paginated(false)
            ->defaultSort('bounced_at', 'desc');
    }
}
