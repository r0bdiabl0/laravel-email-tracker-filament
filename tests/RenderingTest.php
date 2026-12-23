<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Tests;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTracker\Models\SentEmail;
use R0bdiabl0\EmailTrackerFilament\EmailTrackerFilamentPlugin;
use R0bdiabl0\EmailTrackerFilament\Filament\Pages\EmailTrackerDashboard;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource\Pages\ListEmailBounces;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailBounceResource\Pages\ViewEmailBounce;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailComplaintResource\Pages\ListEmailComplaints;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\EmailComplaintResource\Pages\ViewEmailComplaint;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource\Pages\ListSentEmails;
use R0bdiabl0\EmailTrackerFilament\Filament\Resources\SentEmailResource\Pages\ViewSentEmail;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailDeliveryChart;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\EmailStatsOverview;
use R0bdiabl0\EmailTrackerFilament\Filament\Widgets\RecentActivityWidget;

class RenderingTest extends TestCase
{
    #[DataProvider('resources')]
    public function test_list_page_renders(string $list, string $view, string $modelKey, array $attributes): void
    {
        $record = $this->createRecord($modelKey, $attributes);

        Livewire::test($list)
            ->assertOk()
            ->assertCanSeeTableRecords([$record]);
    }

    #[DataProvider('resources')]
    public function test_view_page_renders(string $list, string $view, string $modelKey, array $attributes): void
    {
        $record = $this->createRecord($modelKey, $attributes);

        Livewire::test($view, ['record' => $record->getRouteKey()])
            ->assertOk()
            ->assertSee($attributes['email']);
    }

    public function test_view_page_shows_hidden_tracking_flags_as_on(): void
    {
        $record = SentEmail::forceCreate([
            'email' => 'tracked@example.com',
            'message_id' => 'tracked-message',
            'sent_at' => '2026-01-01 12:00:00',
            'bounce_tracking' => true,
            'complaint_tracking' => true,
            'delivery_tracking' => true,
        ]);

        Livewire::test(ViewSentEmail::class, ['record' => $record->getRouteKey()])
            ->assertSchemaStateSet([
                'bounce_tracking' => true,
                'complaint_tracking' => true,
                'delivery_tracking' => true,
            ]);
    }

    public static function resources(): array
    {
        return [
            'sent emails' => [ListSentEmails::class, ViewSentEmail::class, 'sent_email', [
                'email' => 'sent@example.com',
                'message_id' => 'test-message',
                'provider' => 'ses',
                'sent_at' => '2026-01-01 12:00:00',
            ]],
            'bounces' => [ListEmailBounces::class, ViewEmailBounce::class, 'email_bounce', [
                'email' => 'bounced@example.com',
                'type' => 'Permanent',
                'provider' => 'ses',
                'bounced_at' => '2026-01-01 12:00:00',
            ]],
            'complaints' => [ListEmailComplaints::class, ViewEmailComplaint::class, 'email_complaint', [
                'email' => 'complaint@example.com',
                'type' => 'abuse',
                'provider' => 'ses',
                'complained_at' => '2026-01-01 12:00:00',
            ]],
        ];
    }

    #[DataProvider('widgets')]
    public function test_widget_renders(string $widget, string $heading): void
    {
        Livewire::withoutLazyLoading()
            ->test($widget)
            ->assertOk()
            ->assertSee($heading);
    }

    public static function widgets(): array
    {
        return [
            'delivery chart' => [EmailDeliveryChart::class, 'Email Activity'],
            'stats overview' => [EmailStatsOverview::class, 'Emails Sent'],
            'recent activity' => [RecentActivityWidget::class, 'Recent Activity'],
        ];
    }

    public function test_dashboard_renders(): void
    {
        self::assertStringEndsWith('/admin/email-tracker', EmailTrackerDashboard::getUrl());

        Livewire::test(EmailTrackerDashboard::class)
            ->assertOk()
            ->assertSee('Email Tracker');
    }

    public function test_sent_email_resource_uses_the_configured_model(): void
    {
        config()->set('email-tracker.models.sent_email', CustomSentEmail::class);

        self::assertSame(CustomSentEmail::class, SentEmailResource::getModel());
    }

    public function test_resource_table_defaults_can_be_extended_or_replaced(): void
    {
        EmailTrackerFilamentPlugin::get()->configureResourceTable(
            SentEmailResource::class,
            function (Table $table): void {
                $table->pushColumns([TextColumn::make('delivery_tracking')])
                    ->filters([Filter::make('tracked')->query(fn ($query) => $query->where('delivery_tracking', true))]);
            },
        );

        $page = Livewire::test(ListSentEmails::class)
            ->assertTableColumnExists('email')
            ->assertTableColumnExists('delivery_tracking')
            ->assertTableFilterExists('tracked');

        self::assertNull($page->instance()->getTable()->getFilter('provider'));
    }

    private function createRecord(string $modelKey, array $attributes): Model
    {
        if ($modelKey !== 'sent_email') {
            $sentEmail = SentEmail::forceCreate([
                'email' => $attributes['email'],
                'message_id' => 'original-message',
                'sent_at' => '2026-01-01 11:00:00',
            ]);
            $attributes['sent_email_id'] = $sentEmail->getKey();
        }

        return ModelResolver::get($modelKey)::forceCreate($attributes);
    }
}

class CustomSentEmail extends SentEmail {}
