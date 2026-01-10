<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    |
    | Configure how Email Tracker appears in the Filament navigation.
    |
    */

    'navigation' => [
        'group' => 'Email Tracker',
        'icon' => 'heroicon-o-envelope',
        'sort' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    |
    | Configure the Email Tracker dashboard page.
    |
    */

    'dashboard' => [
        'enabled' => true,
        'path' => 'email-tracker',
        'title' => 'Email Tracker',
    ],

    /*
    |--------------------------------------------------------------------------
    | Resources
    |--------------------------------------------------------------------------
    |
    | Enable or disable individual resource pages.
    |
    */

    'resources' => [
        'sent_emails' => true,
        'bounces' => true,
        'complaints' => true,
        'opens' => false, // Opens can be high volume
        'links' => false, // Links can be high volume
    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    |
    | Configure which widgets appear on the dashboard.
    |
    */

    'widgets' => [
        'stats_overview' => true,
        'delivery_chart' => true,
        'recent_activity' => true,
        'top_bounces' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Date Range
    |--------------------------------------------------------------------------
    |
    | Default date range for statistics (in days).
    |
    */

    'default_days' => 30,

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Default pagination settings for resource tables.
    |
    */

    'pagination' => [
        'default' => 25,
        'options' => [10, 25, 50, 100],
    ],
];
