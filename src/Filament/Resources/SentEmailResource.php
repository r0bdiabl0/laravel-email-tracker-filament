<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource\Pages;

class SentEmailResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Email Tracker';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'email';

    public static function getModel(): string
    {
        return ModelResolver::get('sent_email');
    }

    public static function getNavigationLabel(): string
    {
        return 'Sent Emails';
    }

    public static function getModelLabel(): string
    {
        return 'Sent Email';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Sent Emails';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Email Details')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->label('Recipient')
                            ->disabled(),

                        Forms\Components\TextInput::make('message_id')
                            ->label('Message ID')
                            ->disabled(),

                        Forms\Components\TextInput::make('provider')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('sent_at')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('delivered_at')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Tracking Status')
                    ->schema([
                        Forms\Components\Toggle::make('bounce_tracking')
                            ->disabled(),

                        Forms\Components\Toggle::make('complaint_tracking')
                            ->disabled(),

                        Forms\Components\Toggle::make('delivery_tracking')
                            ->disabled(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->label('Recipient')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('provider')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('message_id')
                    ->label('Message ID')
                    ->searchable()
                    ->toggleable()
                    ->limit(20)
                    ->tooltip(fn ($record) => $record->message_id),

                Tables\Columns\IconColumn::make('delivered_at')
                    ->label('Delivered')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->getStateUsing(fn ($record) => $record->delivered_at !== null),

                Tables\Columns\IconColumn::make('bounced')
                    ->label('Bounced')
                    ->boolean()
                    ->trueIcon('heroicon-o-x-circle')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('danger')
                    ->falseColor('gray')
                    ->getStateUsing(fn ($record) => $record->emailBounce()->exists()),

                Tables\Columns\IconColumn::make('complained')
                    ->label('Complaint')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('danger')
                    ->falseColor('gray')
                    ->getStateUsing(fn ($record) => $record->emailComplaint()->exists()),

                Tables\Columns\TextColumn::make('sent_at')
                    ->dateTime()
                    ->sortable()
                    ->since(),

                Tables\Columns\TextColumn::make('batch.name')
                    ->label('Batch')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sent_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('provider')
                    ->options(fn () => static::getModel()::distinct()->pluck('provider', 'provider')->toArray()),

                Tables\Filters\TernaryFilter::make('delivered')
                    ->label('Delivered')
                    ->nullable()
                    ->trueLabel('Delivered')
                    ->falseLabel('Not Delivered')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('delivered_at'),
                        false: fn ($query) => $query->whereNull('delivered_at'),
                    ),

                Tables\Filters\Filter::make('bounced')
                    ->label('Bounced')
                    ->query(fn ($query) => $query->whereHas('emailBounce')),

                Tables\Filters\Filter::make('complained')
                    ->label('Complained')
                    ->query(fn ($query) => $query->whereHas('emailComplaint')),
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSentEmails::route('/'),
            'view' => Pages\ViewSentEmail::route('/{record}'),
        ];
    }
}
