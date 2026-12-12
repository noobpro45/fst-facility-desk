<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportRating;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardStatsService
{
    /**
     * Build role-adaptive dashboard statistics, Chart.js datasets, rating summaries, and recent reports.
     *
     * @return array<string, mixed>
     */
    public function buildForUser(User $user): array
    {
        $scopedReportsQuery = $this->scopedReportsQuery($user);

        $statusCounts = $this->computeStatusCounts(clone $scopedReportsQuery);
        $total = array_sum($statusCounts);
        $active = $statusCounts[ReportStatus::Pending->value] + $statusCounts[ReportStatus::InProgress->value];
        $resolutionRate = $total > 0
            ? (int) round(($statusCounts[ReportStatus::Resolved->value] / $total) * 100)
            : 0;

        $unassignedPending = Report::query()
            ->where('status', ReportStatus::Pending->value)
            ->whereNull('assigned_to')
            ->count();

        $officerMetrics = $user->isPetugas()
            ? [
                'unassigned_queue' => $unassignedPending,
                'my_active' => Report::query()
                    ->where('assigned_to', $user->id)
                    ->whereIn('status', [ReportStatus::Pending->value, ReportStatus::InProgress->value])
                    ->count(),
                'my_resolved' => Report::query()
                    ->where('assigned_to', $user->id)
                    ->where('status', ReportStatus::Resolved->value)
                    ->count(),
                'my_total' => Report::query()
                    ->where('assigned_to', $user->id)
                    ->count(),
            ]
            : null;

        $awaitingRatingCount = $user->isPelapor()
            ? Report::query()
                ->where('user_id', $user->id)
                ->where('status', ReportStatus::Resolved->value)
                ->doesntHave('rating')
                ->count()
            : 0;

        $ratingSummary = $this->computeRatingSummary($user, $awaitingRatingCount);
        $statusChart = $this->buildStatusChart($statusCounts, $total);
        $categoryChart = $this->buildCategoryChart($user);

        $recentReports = (clone $scopedReportsQuery)
            ->with(['category', 'location', 'reporter', 'assignee', 'rating'])
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $buildingHotspots = $this->buildBuildingHotspots($user);

        $roleSummary = [
            'total_users' => User::count(),
            'admins' => User::where('role', UserRole::Admin->value)->count(),
            'staff' => User::where('role', UserRole::Petugas->value)->count(),
            'reporters' => User::where('role', UserRole::Pelapor->value)->count(),
        ];

        return [
            'scope' => match ($user->role) {
                UserRole::Admin => 'global',
                UserRole::Petugas => 'operational',
                UserRole::Pelapor => 'personal',
            },
            'kpis' => [
                'total' => $total,
                'pending' => $statusCounts[ReportStatus::Pending->value],
                'in_progress' => $statusCounts[ReportStatus::InProgress->value],
                'resolved' => $statusCounts[ReportStatus::Resolved->value],
                'rejected' => $statusCounts[ReportStatus::Rejected->value],
                'active' => $active,
                'unassigned_pending' => $unassignedPending,
                'resolution_rate' => $resolutionRate,
            ],
            'officerMetrics' => $officerMetrics,
            'ratingSummary' => $ratingSummary,
            'statusChart' => $statusChart,
            'categoryChart' => $categoryChart,
            'recentReports' => $recentReports,
            'buildingHotspots' => $buildingHotspots,
            'roleSummary' => $roleSummary,
        ];
    }

    private function scopedReportsQuery(User $user): Builder
    {
        $query = Report::query();

        if ($user->isPelapor()) {
            return $query->where('user_id', $user->id);
        }

        if ($user->isPetugas()) {
            return $query->where(function (Builder $q) use ($user) {
                $q->where('assigned_to', $user->id)
                    ->orWhere(function (Builder $unclaimed) {
                        $unclaimed->whereNull('assigned_to')
                            ->where('status', ReportStatus::Pending->value);
                    });
            });
        }

        return $query;
    }

    /**
     * @return array<string, int>
     */
    private function computeStatusCounts(Builder $query): array
    {
        $raw = $query
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $counts = [];
        foreach (ReportStatus::cases() as $status) {
            $counts[$status->value] = (int) ($raw[$status->value] ?? 0);
        }

        return $counts;
    }

    /**
     * @return array<string, mixed>
     */
    private function computeRatingSummary(User $user, int $awaitingRatingCount): array
    {
        $ratingsQuery = ReportRating::query()->with(['report', 'rater']);

        if ($user->isPelapor()) {
            $ratingsQuery->where('user_id', $user->id);
        } elseif ($user->isPetugas()) {
            $ratingsQuery->whereHas('report', function (Builder $q) use ($user) {
                $q->where('assigned_to', $user->id);
            });
        }

        $count = (clone $ratingsQuery)->count();
        $average = $count > 0
            ? round((float) (clone $ratingsQuery)->avg('rating'), 1)
            : null;

        $distributionRaw = (clone $ratingsQuery)
            ->selectRaw('rating, COUNT(*) as aggregate')
            ->groupBy('rating')
            ->pluck('aggregate', 'rating');

        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $starCount = (int) ($distributionRaw[$star] ?? 0);
            $distribution[$star] = [
                'count' => $starCount,
                'percentage' => $count > 0 ? (int) round(($starCount / $count) * 100) : 0,
            ];
        }

        $latest = (clone $ratingsQuery)
            ->latest('created_at')
            ->latest('id')
            ->first();

        return [
            'average' => $average,
            'average_formatted' => $average !== null ? number_format($average, 1, '.', '') : '—',
            'count' => $count,
            'distribution' => $distribution,
            'latest' => $latest,
            'awaiting_count' => $awaitingRatingCount,
        ];
    }

    /**
     * @param  array<string, int>  $statusCounts
     * @return array<string, mixed>
     */
    private function buildStatusChart(array $statusCounts, int $total): array
    {
        $palette = [
            ReportStatus::Pending->value => '#D97706',
            ReportStatus::InProgress->value => '#1E3A8A',
            ReportStatus::Resolved->value => '#047857',
            ReportStatus::Rejected->value => '#94A3B8',
        ];

        $labels = [];
        $values = [];
        $colors = [];
        $items = [];

        foreach (ReportStatus::cases() as $status) {
            $count = $statusCounts[$status->value] ?? 0;
            $percentage = $total > 0 ? (int) round(($count / $total) * 100) : 0;

            $labels[] = $status->label();
            $values[] = $count;
            $colors[] = $palette[$status->value];
            $items[] = [
                'key' => $status->value,
                'label' => $status->label(),
                'count' => $count,
                'percentage' => $percentage,
                'color' => $palette[$status->value],
            ];
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'colors' => $colors,
            'total' => $total,
            'items' => $items,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCategoryChart(User $user): array
    {
        $categories = Category::query()
            ->orderBy('id')
            ->get();

        $totalByCategory = (clone $this->scopedReportsQuery($user))
            ->selectRaw('category_id, COUNT(*) as aggregate')
            ->groupBy('category_id')
            ->pluck('aggregate', 'category_id');

        $activeByCategory = (clone $this->scopedReportsQuery($user))
            ->whereIn('status', [ReportStatus::Pending->value, ReportStatus::InProgress->value])
            ->selectRaw('category_id, COUNT(*) as aggregate')
            ->groupBy('category_id')
            ->pluck('aggregate', 'category_id');

        $labels = [];
        $totals = [];
        $active = [];
        $completed = [];

        foreach ($categories as $category) {
            $catTotal = (int) ($totalByCategory[$category->id] ?? 0);
            $catActive = (int) ($activeByCategory[$category->id] ?? 0);

            $labels[] = $category->localizedName();
            $totals[] = $catTotal;
            $active[] = $catActive;
            $completed[] = max(0, $catTotal - $catActive);
        }

        return [
            'labels' => $labels,
            'totals' => $totals,
            'active' => $active,
            'completed' => $completed,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildBuildingHotspots(User $user): array
    {
        $locations = Location::query()
            ->where('is_active', true)
            ->orderBy('building')
            ->orderBy('code')
            ->get();

        if ($locations->isEmpty()) {
            return [];
        }

        $scopedReports = (clone $this->scopedReportsQuery($user))
            ->select(['location_id', 'status'])
            ->get();

        $byLocation = $scopedReports->groupBy('location_id');

        return $locations
            ->groupBy('building')
            ->map(function ($buildingLocations, string $building) use ($byLocation) {
                $total = 0;
                $active = 0;

                foreach ($buildingLocations as $loc) {
                    $locReports = $byLocation->get($loc->id, collect());
                    $total += $locReports->count();
                    $active += $locReports->filter(
                        fn (Report $r) => in_array($r->status, [ReportStatus::Pending, ReportStatus::InProgress], true)
                    )->count();
                }

                return [
                    'building' => $building,
                    'rooms_count' => $buildingLocations->count(),
                    'active_reports' => $active,
                    'total_reports' => $total,
                ];
            })
            ->sortByDesc(fn (array $item) => ($item['active_reports'] * 100) + $item['total_reports'])
            ->values()
            ->take(4)
            ->all();
    }
}
