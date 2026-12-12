<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $roleSummary = [
            'total_users' => User::count(),
            'admins' => User::where('role', UserRole::Admin->value)->count(),
            'staff' => User::where('role', UserRole::Petugas->value)->count(),
            'reporters' => User::where('role', UserRole::Pelapor->value)->count(),
        ];

        $recentUsers = $user->isAdmin()
            ? User::latest('id')->take(5)->get()
            : collect();

        return view('dashboard.index', [
            'user' => $user,
            'roleSummary' => $roleSummary,
            'recentUsers' => $recentUsers,
        ]);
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
