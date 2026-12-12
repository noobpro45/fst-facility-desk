<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Report $report): bool
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Petugas)) {
            return true;
        }

        return $report->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Pelapor);
    }

    public function update(User $user, Report $report): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPelapor()) {
            return $report->user_id === $user->id && $report->isPending();
        }

        return false;
    }

    public function delete(User $user, Report $report): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPelapor()) {
            return $report->user_id === $user->id && $report->isPending();
        }

        return false;
    }

    public function assign(User $user, Report $report): bool
    {
        return $user->isAdmin() && ! $report->isResolved() && ! $report->isRejected();
    }

    public function claim(User $user, Report $report): bool
    {
        return $user->isPetugas()
            && $report->isPending()
            && $report->assigned_to === null;
    }

    public function updateStatus(User $user, Report $report): bool
    {
        if ($report->isResolved() || $report->isRejected()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPetugas()) {
            return $report->assigned_to === null || $report->assigned_to === $user->id;
        }

        return false;
    }
}
