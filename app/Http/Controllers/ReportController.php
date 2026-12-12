<?php

namespace App\Http\Controllers;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportCreatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Report::class);

        $user = $request->user();
        $filters = $this->extractFilters($request);

        $query = Report::query()
            ->with(['reporter', 'assignee', 'category', 'location'])
            ->filter($filters);

        if ($user->isPelapor()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isPetugas() && $filters['scope'] === 'mine') {
            $query->where('assigned_to', $user->id);
        }

        $reports = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'filters' => $filters,
            'categories' => Category::query()->orderBy('name_id')->get(),
            'locations' => Location::query()->orderBy('building')->orderBy('floor')->orderBy('room')->get(),
            'buildings' => Location::query()->select('building')->distinct()->orderBy('building')->pluck('building'),
            'statuses' => ReportStatus::cases(),
            'priorities' => ReportPriority::cases(),
        ]);
    }

    public function history(Request $request): View
    {
        $this->authorize('viewAny', Report::class);

        $user = $request->user();
        $filters = $this->extractFilters($request);

        $baseQuery = Report::query()->where('user_id', $user->id);

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', ReportStatus::Pending->value)->count(),
            'in_progress' => (clone $baseQuery)->where('status', ReportStatus::InProgress->value)->count(),
            'resolved' => (clone $baseQuery)->where('status', ReportStatus::Resolved->value)->count(),
            'rejected' => (clone $baseQuery)->where('status', ReportStatus::Rejected->value)->count(),
        ];

        $reports = (clone $baseQuery)
            ->with(['assignee', 'category', 'location'])
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.history', [
            'reports' => $reports,
            'summary' => $summary,
            'filters' => $filters,
            'categories' => Category::query()->orderBy('name_id')->get(),
            'buildings' => Location::query()->select('building')->distinct()->orderBy('building')->pluck('building'),
            'statuses' => ReportStatus::cases(),
            'priorities' => ReportPriority::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Report::class);

        return view('reports.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name_id')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('building')->orderBy('floor')->orderBy('room')->get(),
            'priorities' => ReportPriority::cases(),
        ]);
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $photoPath = Storage::disk('public')->putFile('reports', $request->file('photo'));

        $report = Report::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->integer('category_id'),
            'location_id' => $request->integer('location_id'),
            'priority' => $request->string('priority')->toString(),
            'title' => $request->string('title')->toString(),
            'description' => $request->string('description')->toString(),
            'photo_path' => $photoPath,
            'status' => ReportStatus::Pending,
        ]);

        $recipients = User::query()
            ->whereIn('role', [UserRole::Admin->value, UserRole::Petugas->value])
            ->where('is_active', true)
            ->where('id', '!=', $request->user()->id)
            ->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new ReportCreatedNotification($report, $request->user()));
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.created', ['code' => $report->ticket_code]));
    }

    public function show(Report $report): View
    {
        $this->authorize('view', $report);

        $report->load(['reporter', 'assignee', 'category', 'location', 'comments.author', 'rating.rater']);

        // Only admins can assign officers, so skip the query for everyone else.
        $officers = auth()->user()->isAdmin()
            ? User::query()
                ->where('role', UserRole::Petugas->value)
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
            : collect();

        return view('reports.show', [
            'report' => $report,
            'officers' => $officers,
        ]);
    }

    public function edit(Report $report): View
    {
        $this->authorize('update', $report);

        return view('reports.edit', [
            'report' => $report->load('location'),
            'categories' => Category::query()->where('is_active', true)->orderBy('name_id')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('building')->orderBy('floor')->orderBy('room')->get(),
            'priorities' => ReportPriority::cases(),
        ]);
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        $data = [
            'category_id' => $request->integer('category_id'),
            'location_id' => $request->integer('location_id'),
            'priority' => $request->string('priority')->toString(),
            'title' => $request->string('title')->toString(),
            'description' => $request->string('description')->toString(),
        ];

        if ($request->hasFile('photo')) {
            $oldPhotoPath = $report->photo_path;
            $data['photo_path'] = Storage::disk('public')->putFile('reports', $request->file('photo'));

            if ($oldPhotoPath && Storage::disk('public')->exists($oldPhotoPath)) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        }

        $report->update($data);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.updated', ['code' => $report->ticket_code]));
    }

    public function destroy(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $ticketCode = $report->ticket_code;

        if ($report->photo_path && Storage::disk('public')->exists($report->photo_path)) {
            Storage::disk('public')->delete($report->photo_path);
        }

        if ($report->resolution_photo_path && Storage::disk('public')->exists($report->resolution_photo_path)) {
            Storage::disk('public')->delete($report->resolution_photo_path);
        }

        $report->delete();

        $redirectRoute = $request->user()->isPelapor() ? 'reports.history' : 'reports.index';

        return redirect()
            ->route($redirectRoute)
            ->with('status', __('reports.messages.deleted', ['code' => $ticketCode]));
    }

    private function extractFilters(Request $request): array
    {
        return [
            'search' => trim((string) $request->query('search', '')),
            'category_id' => $request->query('category_id', ''),
            'building' => $request->query('building', ''),
            'location_id' => $request->query('location_id', ''),
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'date_from' => $request->query('date_from', ''),
            'date_to' => $request->query('date_to', ''),
            'scope' => $request->query('scope', 'all'),
        ];
    }
}
