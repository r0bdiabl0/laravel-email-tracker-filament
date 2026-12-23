<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Resources;

use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTrackerFilament\EmailTrackerFilamentPlugin;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource\Pages;
use UnitEnum;

class EmailBounceResource extends Resource
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-x-circle';

    protected static string|UnitEnum|null $navigationGroup = 'Email Tracker';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'email';

    public static function getModel(): string
    {
        return ModelResolver::get('email_bounce');
    }

    public static function getNavigationLabel(): string
    {
        return 'Bounces';
    }

    public static function getModelLabel(): string
    {
        return 'Bounce';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Bounces';
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('bounced_at', '>=', now()->subDays(7))->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Bounce Details')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->disabled(),

                        Forms\Components\TextInput::make('type')
                            ->disabled(),

                        Forms\Components\TextInput::make('provider')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('bounced_at')
                            ->disabled(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Permanent' => 'danger',
                        'Transient' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('provider')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('sentEmail.message_id')
                    ->label('Message ID')
                    ->toggleable()
                    ->limit(20),

                Tables\Columns\TextColumn::make('bounced_at')
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->defaultSort('bounced_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Permanent' => 'Permanent',
                        'Transient' => 'Transient',
                    ]),

                Tables\Filters\SelectFilter::make('provider')
                    ->options(fn () => static::getModel()::distinct()->pluck('provider', 'provider')->toArray()),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);

        return EmailTrackerFilamentPlugin::applyResourceTableConfiguration(static::class, $table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmailBounces::route('/'),
            'view' => Pages\ViewEmailBounce::route('/{record}'),
        ];
    }
}
