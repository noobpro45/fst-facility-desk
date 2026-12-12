<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreReportCommentRequest;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\User;
use App\Notifications\ReportCommentedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class ReportCommentController extends Controller
{
    public function store(StoreReportCommentRequest $request, Report $report): RedirectResponse
    {
        $actor = $request->user();

        $comment = ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $actor->id,
            'body' => $request->string('body')->toString(),
            'is_status_update' => false,
        ]);

        $recipients = $this->resolveRecipients($report, $actor);

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new ReportCommentedNotification($report, $comment, $actor));
        }

        return redirect()
            ->route('reports.show', ['report' => $report, '#comments'])
            ->with('status', __('reports.messages.comment_added'));
    }

    public function destroy(Report $report, ReportComment $comment): RedirectResponse
    {
        abort_if($comment->report_id !== $report->id, 404);

        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->route('reports.show', ['report' => $report, '#comments'])
            ->with('status', __('reports.messages.comment_deleted'));
    }

    /**
     * @return Collection<int, User>
     */
    private function resolveRecipients(Report $report, User $actor): Collection
    {
        $report->loadMissing(['reporter', 'assignee']);

        $recipients = collect();

        if ($actor->isPelapor()) {
            if ($report->assignee && $report->assignee->is_active) {
                $recipients->push($report->assignee);
            }

            $admins = User::query()
                ->where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->get();

            $recipients = $recipients->merge($admins);

            if ($report->assignee === null) {
                $officers = User::query()
                    ->where('role', UserRole::Petugas->value)
                    ->where('is_active', true)
                    ->get();

                $recipients = $recipients->merge($officers);
            }
        } else {
            if ($report->reporter && $report->reporter->is_active) {
                $recipients->push($report->reporter);
            }

            if ($report->assignee && $report->assignee->is_active) {
                $recipients->push($report->assignee);
            }
        }

        return $recipients
            ->unique('id')
            ->reject(fn (User $user) => $user->id === $actor->id)
            ->values();
    }
}
