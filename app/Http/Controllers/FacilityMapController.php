<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityMapController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeStatuses = [
            ReportStatus::Pending->value,
            ReportStatus::InProgress->value,
        ];

        $locations = Location::query()
            ->where('is_active', true)
            ->withCount([
                'reports as total_reports_count',
                'reports as active_reports_count' => function (Builder $query) use ($activeStatuses) {
                    $query->whereIn('status', $activeStatuses);
                },
            ])
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('code')
            ->get();

        $visibleActiveReportsQuery = Report::query()
            ->whereIn('status', $activeStatuses)
            ->whereIn('location_id', $locations->pluck('id'))
            ->latest('created_at');

        if ($user->isPelapor()) {
            $visibleActiveReportsQuery->where('user_id', $user->id);
        }

        $visibleReportsByLocation = $visibleActiveReportsQuery
            ->get()
            ->groupBy('location_id');

        $mapLocations = $locations->map(function (Location $location) use ($visibleReportsByLocation) {
            $tickets = $visibleReportsByLocation
                ->get($location->id, collect())
                ->take(3)
                ->map(fn (Report $report) => [
                    'ticket_code' => $report->ticket_code,
                    'title' => $report->title,
                    'status_value' => $report->status->value,
                    'status_label' => $report->status->label(),
                    'url' => route('reports.show', $report),
                ])
                ->values()
                ->all();

            return [
                'id' => $location->id,
                'code' => $location->code,
                'building' => $location->building,
                'floor' => $location->floor,
                'room' => $location->room,
                'description' => $location->description,
                'has_coordinates' => $location->hasCoordinates(),
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'coordinates_label' => $location->formattedCoordinates(),
                'embed_url' => $location->googleMapsEmbedUrl(18),
                'external_url' => $location->googleMapsUrl(),
                'active_reports_count' => (int) $location->active_reports_count,
                'total_reports_count' => (int) $location->total_reports_count,
                'filter_reports_url' => route('reports.index', ['building' => $location->building]),
                'create_report_url' => route('reports.create', ['location_id' => $location->id]),
                'visible_tickets' => $tickets,
            ];
        })->values();

        $buildings = $locations->pluck('building')->unique()->values();

        $requestedBuilding = (string) $request->query('building', '');
        $initialBuilding = $buildings->contains($requestedBuilding) ? $requestedBuilding : '';

        $requestedCode = (string) $request->query('location', '');
        $initialLocation = $mapLocations->firstWhere('code', $requestedCode)
            ?? ($initialBuilding !== ''
                ? $mapLocations->firstWhere('building', $initialBuilding)
                : null)
            ?? $mapLocations->sortByDesc('active_reports_count')->first();

        $summary = [
            'total_locations' => $mapLocations->count(),
            'buildings_count' => $buildings->count(),
            'locations_with_active' => $mapLocations->where('active_reports_count', '>', 0)->count(),
            'active_reports_total' => $mapLocations->sum('active_reports_count'),
        ];

        $googleMapsApiKey = trim((string) config('services.google_maps.api_key', ''));

        return view('maps.index', [
            'user' => $user,
            'mapLocations' => $mapLocations,
            'buildings' => $buildings,
            'summary' => $summary,
            'initialBuilding' => $initialBuilding,
            'initialLocationCode' => $initialLocation['code'] ?? '',
            'googleMapsApiKey' => $googleMapsApiKey,
        ]);
    }
}
