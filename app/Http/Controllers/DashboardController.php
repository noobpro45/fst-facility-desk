<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\DashboardStatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardStatsService $statsService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $stats = $this->statsService->buildForUser($user);

        return view('dashboard.index', array_merge([
            'user' => $user,
        ], $stats));
    }

    public function adminOverview(): View
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('admin.overview', [
            'users' => $users,
        ]);
    }

    public function operationsDesk(): View
    {
        $staffMembers = User::whereIn('role', [UserRole::Admin->value, UserRole::Petugas->value])
            ->where('is_active', true)
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('operations.desk', [
            'staffMembers' => $staffMembers,
        ]);
    }
}
