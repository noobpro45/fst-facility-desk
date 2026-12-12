<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\ReportComment;
use App\Models\User;

class ReportCommentPolicy
{
    public function create(User $user, Report $report): bool
    {
        if ($user->hasRole('admin', 'petugas')) {
            return true;
        }

        return $user->isPelapor() && $report->user_id === $user->id;
    }

    public function delete(User $user, ReportComment $comment): bool
    {
        return $user->isAdmin() && ! $comment->is_status_update;
    }
}
