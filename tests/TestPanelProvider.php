<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Tests;

use Filament\Panel;
use Filament\PanelProvider;
use R0bdiabl0\EmailTrackerFilament\EmailTrackerFilamentPlugin;

class TestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->plugin(EmailTrackerFilamentPlugin::make());
    }
}
