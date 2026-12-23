# Laravel Email Tracker - Filament Plugin

[![Latest Version on Packagist](https://img.shields.io/packagist/v/r0bdiabl0/laravel-email-tracker-filament.svg?style=flat-square)](https://packagist.org/packages/r0bdiabl0/laravel-email-tracker-filament)
[![License](https://img.shields.io/packagist/l/r0bdiabl0/laravel-email-tracker-filament.svg?style=flat-square)](https://packagist.org/packages/r0bdiabl0/laravel-email-tracker-filament)

A **Filament admin panel plugin** for [Laravel Email Tracker](https://github.com/r0bdiabl0/laravel-email-tracker). Provides dashboard widgets, statistics, and resource pages for managing your email tracking data.

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Setup](#setup)
- [Dashboard](#dashboard)
- [Resources](#resources)
- [Customizing Resource Tables](#customizing-resource-tables)
- [Custom Models](#custom-models)
- [Statistics Service](#statistics-service)
- [Configuration](#configuration)
- [Widgets on Other Dashboards](#widgets-on-other-dashboards)
- [Related Packages](#related-packages)
- [Contributing](#contributing)
- [Credits](#credits)
- [License](#license)

## Features

- **Dashboard Widgets** - Overview stats, delivery charts, health scores
- **Sent Emails Resource** - Browse, search, and filter sent emails
- **Bounces Resource** - View and manage bounce records with severity badges
- **Complaints Resource** - Track spam complaints
- **Statistics Service** - Aggregated stats for custom integrations

## Requirements

- PHP 8.2 or later (PHP 8.3 or later with Laravel 13)
- Laravel 12 or 13
- Filament 4 or 5
- [r0bdiabl0/laravel-email-tracker](https://github.com/r0bdiabl0/laravel-email-tracker) ^1.7

Version 2 removes Filament 3 support. If your application must remain on Filament 3, continue using the 1.x release line. See the [upgrade guide](UPGRADE.md) for steps to move from 1.x.

Composer 2.9 blocks Filament installs until Filament allows openspout 5.16.1 or newer. The block is advisory PKSA-fzw3-cjhk-3239, a memory exhaustion bug in the ODS and XLSX readers. This plugin does not read spreadsheets. If your application doesn't import ODS or XLSX files from untrusted users, it can ignore that advisory in its own `composer.json` under `config.audit.ignore` until Filament accepts a fixed openspout release. The exception covers the whole application, so don't add it if you accept spreadsheet uploads.

## Installation

First, install the main email tracker package if you haven't:

```bash
composer require r0bdiabl0/laravel-email-tracker
php artisan email-tracker:install
```

Then install the Filament plugin:

```bash
composer require 'r0bdiabl0/laravel-email-tracker-filament:^2.0'
```

Optionally publish the config:

```bash
php artisan vendor:publish --tag=email-tracker-filament-config
```

## Setup

Register the plugin in your Filament panel provider:

```php
use R0bdiabl0\EmailTrackerFilament\EmailTrackerFilamentPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            EmailTrackerFilamentPlugin::make(),
        ]);
}
```

### Customizing the Plugin

```php
EmailTrackerFilamentPlugin::make()
    ->resources(true)      // Enable/disable resource pages
    ->widgets(true)        // Enable/disable dashboard widgets
    ->dashboard(true)      // Enable/disable dedicated dashboard page
```

## Dashboard

The plugin adds an "Email Tracker" dashboard with:

- **Stats Overview** - Sent, delivered, bounced, complained, opened counts with rates
- **Health Score** - 0-100 score based on bounce/complaint rates
- **Delivery Chart** - Daily trends for sent/delivered/bounced
- **Recent Activity** - Latest bounces and events

## Resources

### Sent Emails

Browse all tracked emails with:
- Search by recipient or message ID
- Filter by provider, delivery status, bounce status
- View delivery/bounce/complaint status icons
- Batch filtering

### Bounces

View bounce records with:
- Permanent vs Transient type badges
- Provider filtering
- Navigation badge showing recent bounce count

### Complaints

View spam complaints with:
- Provider filtering
- Link to original sent email
- Navigation badge showing recent complaint count

## Customizing Resource Tables

Configure a resource table from the panel plugin registration. The callback receives the resource's default table configuration.

```php
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use R0bdiabl0\EmailTrackerFilament\EmailTrackerFilamentPlugin;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource;

EmailTrackerFilamentPlugin::make()
    ->configureResourceTable(SentEmailResource::class, function (Table $table): void {
        $table->pushColumns([
            IconColumn::make('delivery_tracking')->boolean(),
        ])->pushFilters([
            Filter::make('delivery_tracking')
                ->query(fn (Builder $query): Builder => $query->where('delivery_tracking', true)),
        ]);
    });
```

Use `pushColumns()` and `pushFilters()` to extend the table, or `columns()` and `filters()` to replace the defaults. Configure each resource independently using its class.

## Custom Models

Resources use the model classes configured in `email-tracker.models` through the core package's model resolver. Set your custom model classes in `config/email-tracker.php` under `models.sent_email`, `models.email_bounce`, and `models.email_complaint`. The resource tables expect the fields and relationships used by the core models.

## Statistics Service

Use the `Stats` service for custom queries:

```php
use R0bdiabl0\EmailTrackerFilament\Services\Stats;

// Get summary stats
$stats = Stats::make()->getSummary();
// Returns: total_sent, total_delivered, bounce_rate, etc.

// Filter by provider
$sesStats = Stats::make()
    ->forProvider('ses')
    ->lastDays(7)
    ->getSummary();

// Get daily data for charts
$dailyData = Stats::make()->getDailyData();

// Get stats by provider
$byProvider = Stats::make()->getByProvider();

// Get health score (0-100)
$score = Stats::make()->getHealthScore();

// Get recent activity
$activity = Stats::make()->getRecentActivity(15);

// Get top bounced emails
$topBounces = Stats::make()->getTopBounces(10);
```

## Configuration

```php
// config/email-tracker-filament.php

return [
    'navigation' => [
        'group' => 'Email Tracker',
        'icon' => 'heroicon-o-envelope',
        'sort' => 100,
    ],

    'dashboard' => [
        'enabled' => true,
        'path' => 'email-tracker',
        'title' => 'Email Tracker',
    ],

    'resources' => [
        'sent_emails' => true,
        'bounces' => true,
        'complaints' => true,
        'opens' => false,    // High volume, disabled by default
        'links' => false,    // High volume, disabled by default
    ],

    'widgets' => [
        'stats_overview' => true,
        'delivery_chart' => true,
        'recent_activity' => true,
        'top_bounces' => true,
    ],

    'default_days' => 30,

    'pagination' => [
        'default' => 25,
        'options' => [10, 25, 50, 100],
    ],
];
```

## Widgets on Other Dashboards

Use the widgets on your main Filament dashboard:

```php
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailStatsOverview;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailDeliveryChart;

public function panel(Panel $panel): Panel
{
    return $panel
        ->widgets([
            EmailStatsOverview::class,
            EmailDeliveryChart::class,
        ]);
}
```

## Related Packages

- [laravel-email-tracker](https://github.com/r0bdiabl0/laravel-email-tracker) - Main email tracking package (required)
- [laravel-email-tracker-nova](https://github.com/r0bdiabl0/laravel-email-tracker-nova) - Laravel Nova admin panel plugin

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create a feature branch
3. Make your changes with tests
4. Run `composer test` and `composer format`
5. Submit a pull request

For bugs and feature requests, please [open an issue](https://github.com/r0bdiabl0/laravel-email-tracker-filament/issues).

## Credits

- [Robert Pettique](https://github.com/r0bdiabl0) - Author and maintainer

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
