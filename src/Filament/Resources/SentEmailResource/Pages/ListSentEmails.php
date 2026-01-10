<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource\Pages;

use Filament\Resources\Pages\ListRecords;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource;

class ListSentEmails extends ListRecords
{
    protected static string $resource = SentEmailResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
