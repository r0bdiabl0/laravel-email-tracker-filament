<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource\Pages;

use Filament\Resources\Pages\ListRecords;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource;

class ListEmailBounces extends ListRecords
{
    protected static string $resource = EmailBounceResource::class;
}
