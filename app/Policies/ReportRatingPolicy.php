<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportRatingPolicy
{
    public function create(User $user, Report $report): bool
    {
        return $user->isPelapor()
            && $report->user_id === $user->id
            && $report->isResolved()
            && ! $report->rating()->exists();
    }
}
