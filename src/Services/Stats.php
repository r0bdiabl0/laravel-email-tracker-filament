<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerFilament\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use R0bdiabl0\EmailTracker\ModelResolver;

/**
 * Statistics service for email tracking data.
 *
 * Provides efficient queries for Filament dashboards and widgets.
 */
class Stats
{
    protected ?string $provider = null;

    protected ?int $batchId = null;

    protected Carbon $startDate;

    protected Carbon $endDate;

    public function __construct()
    {
        $days = config('email-tracker-filament.default_days', 30);
        $this->startDate = now()->subDays($days)->startOfDay();
        $this->endDate = now()->endOfDay();
    }

    public static function make(): self
    {
        return new self();
    }

    public function forProvider(string $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    public function forBatch(int $batchId): self
    {
        $this->batchId = $batchId;

        return $this;
    }

    public function dateRange(Carbon $start, Carbon $end): self
    {
        $this->startDate = $start->startOfDay();
        $this->endDate = $end->endOfDay();

        return $this;
    }

    public function lastDays(int $days): self
    {
        $this->startDate = now()->subDays($days)->startOfDay();
        $this->endDate = now()->endOfDay();

        return $this;
    }

    /**
     * Get summary counts for overview widgets.
     */
    public function getSummary(): array
    {
        $sentModel = ModelResolver::get('sent_email');
        $bounceModel = ModelResolver::get('email_bounce');
        $complaintModel = ModelResolver::get('email_complaint');
        $openModel = ModelResolver::get('email_open');

        // Build sent query
        $sentQuery = $sentModel::whereBetween('sent_at', [$this->startDate, $this->endDate]);
        if ($this->provider) {
            $sentQuery->where('provider', $this->provider);
        }
        if ($this->batchId) {
            $sentQuery->where('batch_id', $this->batchId);
        }

        $totalSent = $sentQuery->count();
        $totalDelivered = (clone $sentQuery)->whereNotNull('delivered_at')->count();

        // Bounces
        $bounceQuery = $bounceModel::whereBetween('bounced_at', [$this->startDate, $this->endDate]);
        if ($this->provider) {
            $bounceQuery->where('provider', $this->provider);
        }
        $totalBounced = $bounceQuery->count();

        // Complaints
        $complaintQuery = $complaintModel::whereBetween('complained_at', [$this->startDate, $this->endDate]);
        if ($this->provider) {
            $complaintQuery->where('provider', $this->provider);
        }
        $totalComplained = $complaintQuery->count();

        // Opens (need to filter by sent_email_id if provider filter)
        $openQuery = $openModel::whereBetween('opened_at', [$this->startDate, $this->endDate]);
        if ($this->provider || $this->batchId) {
            $sentIds = $sentModel::query()
                ->when($this->provider, fn ($q) => $q->where('provider', $this->provider))
                ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
                ->pluck('id');
            $openQuery->whereIn('sent_email_id', $sentIds);
        }
        $totalOpened = $openQuery->count();

        return [
            'total_sent' => $totalSent,
            'total_delivered' => $totalDelivered,
            'total_bounced' => $totalBounced,
            'total_complained' => $totalComplained,
            'total_opened' => $totalOpened,
            'delivery_rate' => $totalSent > 0 ? round(($totalDelivered / $totalSent) * 100, 1) : 0,
            'bounce_rate' => $totalSent > 0 ? round(($totalBounced / $totalSent) * 100, 2) : 0,
            'complaint_rate' => $totalSent > 0 ? round(($totalComplained / $totalSent) * 100, 3) : 0,
            'open_rate' => $totalDelivered > 0 ? round(($totalOpened / $totalDelivered) * 100, 1) : 0,
        ];
    }

    /**
     * Get daily data for charts.
     */
    public function getDailyData(): Collection
    {
        $sentModel = ModelResolver::get('sent_email');
        $bounceModel = ModelResolver::get('email_bounce');

        // Sent per day
        $sentQuery = $sentModel::selectRaw('DATE(sent_at) as date, COUNT(*) as count')
            ->whereBetween('sent_at', [$this->startDate, $this->endDate])
            ->groupByRaw('DATE(sent_at)');

        if ($this->provider) {
            $sentQuery->where('provider', $this->provider);
        }
        if ($this->batchId) {
            $sentQuery->where('batch_id', $this->batchId);
        }

        $sentData = $sentQuery->pluck('count', 'date');

        // Delivered per day
        $deliveredQuery = $sentModel::selectRaw('DATE(delivered_at) as date, COUNT(*) as count')
            ->whereBetween('delivered_at', [$this->startDate, $this->endDate])
            ->whereNotNull('delivered_at')
            ->groupByRaw('DATE(delivered_at)');

        if ($this->provider) {
            $deliveredQuery->where('provider', $this->provider);
        }
        if ($this->batchId) {
            $deliveredQuery->where('batch_id', $this->batchId);
        }

        $deliveredData = $deliveredQuery->pluck('count', 'date');

        // Bounced per day
        $bouncedQuery = $bounceModel::selectRaw('DATE(bounced_at) as date, COUNT(*) as count')
            ->whereBetween('bounced_at', [$this->startDate, $this->endDate])
            ->groupByRaw('DATE(bounced_at)');

        if ($this->provider) {
            $bouncedQuery->where('provider', $this->provider);
        }

        $bouncedData = $bouncedQuery->pluck('count', 'date');

        // Build complete date range
        $dates = collect();
        $current = $this->startDate->copy();

        while ($current <= $this->endDate) {
            $dateStr = $current->format('Y-m-d');
            $dates->push([
                'date' => $dateStr,
                'sent' => $sentData[$dateStr] ?? 0,
                'delivered' => $deliveredData[$dateStr] ?? 0,
                'bounced' => $bouncedData[$dateStr] ?? 0,
            ]);
            $current->addDay();
        }

        return $dates;
    }

    /**
     * Get stats grouped by provider.
     */
    public function getByProvider(): Collection
    {
        $sentModel = ModelResolver::get('sent_email');

        return $sentModel::selectRaw('provider, COUNT(*) as sent, SUM(CASE WHEN delivered_at IS NOT NULL THEN 1 ELSE 0 END) as delivered')
            ->whereBetween('sent_at', [$this->startDate, $this->endDate])
            ->groupBy('provider')
            ->get()
            ->map(fn ($row) => [
                'provider' => $row->provider,
                'sent' => (int) $row->sent,
                'delivered' => (int) $row->delivered,
                'delivery_rate' => $row->sent > 0 ? round(($row->delivered / $row->sent) * 100, 1) : 0,
            ]);
    }

    /**
     * Get recent activity feed.
     */
    public function getRecentActivity(int $limit = 15): Collection
    {
        $bounceModel = ModelResolver::get('email_bounce');
        $complaintModel = ModelResolver::get('email_complaint');
        $sentModel = ModelResolver::get('sent_email');

        $bounces = $bounceModel::select('email', 'provider', 'bounced_at as timestamp', 'type')
            ->selectRaw("'bounce' as event_type")
            ->orderByDesc('bounced_at')
            ->limit($limit)
            ->get();

        $complaints = $complaintModel::select('email', 'provider', 'complained_at as timestamp', 'type')
            ->selectRaw("'complaint' as event_type")
            ->orderByDesc('complained_at')
            ->limit($limit)
            ->get();

        $deliveries = $sentModel::select('email', 'provider', 'delivered_at as timestamp')
            ->selectRaw("'delivery' as event_type")
            ->selectRaw("NULL as type")
            ->whereNotNull('delivered_at')
            ->orderByDesc('delivered_at')
            ->limit($limit)
            ->get();

        return collect()
            ->merge($bounces)
            ->merge($complaints)
            ->merge($deliveries)
            ->sortByDesc('timestamp')
            ->take($limit)
            ->values();
    }

    /**
     * Get top bounced email addresses.
     */
    public function getTopBounces(int $limit = 10): Collection
    {
        $bounceModel = ModelResolver::get('email_bounce');

        $query = $bounceModel::selectRaw('email, COUNT(*) as bounce_count, MAX(bounced_at) as last_bounce')
            ->whereBetween('bounced_at', [$this->startDate, $this->endDate])
            ->groupBy('email')
            ->orderByDesc('bounce_count')
            ->limit($limit);

        if ($this->provider) {
            $query->where('provider', $this->provider);
        }

        return $query->get();
    }

    /**
     * Calculate email health score (0-100).
     */
    public function getHealthScore(): int
    {
        $summary = $this->getSummary();

        $score = 100;

        // Bounce penalty (up to -40)
        $score -= min(40, $summary['bounce_rate'] * 8);

        // Complaint penalty (up to -40, complaints are serious)
        $score -= min(40, $summary['complaint_rate'] * 400);

        // Low delivery penalty (up to -20)
        if ($summary['delivery_rate'] < 95) {
            $score -= (95 - $summary['delivery_rate']) * 0.5;
        }

        return max(0, (int) round($score));
    }
}
