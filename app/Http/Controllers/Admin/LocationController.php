<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLocationRequest;
use App\Http\Requests\Admin\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Location::class);

        $search = trim((string) $request->query('search', ''));
        $building = trim((string) $request->query('building', ''));
        $status = (string) $request->query('status', 'all');

        $locations = Location::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%")
                        ->orWhere('floor', 'like', "%{$search}%")
                        ->orWhere('room', 'like', "%{$search}%");
                });
            })
            ->when($building !== '', fn ($query) => $query->where('building', $building))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $buildings = Location::query()
            ->select('building')
            ->distinct()
            ->orderBy('building')
            ->pluck('building');

        return view('admin.locations.index', [
            'locations' => $locations,
            'buildings' => $buildings,
            'search' => $search,
            'selectedBuilding' => $building,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Location::class);

        return view('admin.locations.create');
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        Gate::authorize('create', Location::class);

        Location::create($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('status', __('master.locations.created'));
    }

    public function edit(Location $location): View
    {
        Gate::authorize('update', $location);

        return view('admin.locations.edit', [
            'location' => $location,
        ]);
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        Gate::authorize('update', $location);

        $location->update($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('status', __('master.locations.updated'));
    }

    public function destroy(Location $location): RedirectResponse
    {
        Gate::authorize('delete', $location);

        if ($location->isReferencedByReports()) {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', __('master.locations.delete_blocked'));
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('status', __('master.locations.deleted'));
    }
}
