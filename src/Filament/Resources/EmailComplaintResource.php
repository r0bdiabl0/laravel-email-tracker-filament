<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailComplaintResource\Pages;

class EmailComplaintResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationGroup = 'Email Tracker';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'email';

    public static function getModel(): string
    {
        return ModelResolver::get('email_complaint');
    }

    public static function getNavigationLabel(): string
    {
        return 'Complaints';
    }

    public static function getModelLabel(): string
    {
        return 'Complaint';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Complaints';
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('complained_at', '>=', now()->subDays(7))->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Complaint Details')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->disabled(),

                        Forms\Components\TextInput::make('type')
                            ->disabled(),

                        Forms\Components\TextInput::make('provider')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('complained_at')
                            ->disabled(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color('danger')
                    ->sortable(),

                Tables\Columns\TextColumn::make('provider')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('sentEmail.message_id')
                    ->label('Message ID')
                    ->toggleable()
                    ->limit(20),

                Tables\Columns\TextColumn::make('complained_at')
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->defaultSort('complained_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('provider')
                    ->options(fn () => static::getModel()::distinct()->pluck('provider', 'provider')->toArray()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmailComplaints::route('/'),
            'view' => Pages\ViewEmailComplaint::route('/{record}'),
        ];
    }
}
