<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\AssignReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Report;
use App\Models\ReportComment;
use App\Notifications\ReportStatusUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReportStatusController extends Controller
{
    public function assign(AssignReportRequest $request, Report $report): RedirectResponse
    {
        $report->update([
            'assigned_to' => $request->integer('assigned_to'),
        ]);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.assigned'));
    }

    public function claim(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('claim', $report);

        // Atomic claim: prevents two officers from claiming the same ticket concurrently.
        $claimed = Report::query()
            ->whereKey($report->getKey())
            ->whereNull('assigned_to')
            ->update(['assigned_to' => $request->user()->id]);

        if ($claimed === 0) {
            return redirect()
                ->route('reports.show', $report)
                ->with('error', __('reports.validation.invalid_transition'));
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.claimed'));
    }

    public function update(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $nextStatus = ReportStatus::from($request->string('status')->toString());

        if (! $report->status->canTransitionTo($nextStatus)) {
            throw ValidationException::withMessages([
                'status' => __('reports.validation.invalid_transition'),
            ]);
        }

        $data = [
            'status' => $nextStatus,
            'status_note' => $request->filled('status_note')
                ? $request->string('status_note')->toString()
                : $report->status_note,
        ];

        if ($report->assigned_to === null && $request->user()->isPetugas()) {
            $data['assigned_to'] = $request->user()->id;
        }

        if ($nextStatus === ReportStatus::InProgress && $report->processed_at === null) {
            $data['processed_at'] = now();
        }

        if (in_array($nextStatus, [ReportStatus::Resolved, ReportStatus::Rejected], true)) {
            $data['resolved_at'] = now();
        }

        if ($request->hasFile('resolution_photo')) {
            $oldResolutionPath = $report->resolution_photo_path;
            $data['resolution_photo_path'] = Storage::disk('public')->putFile('reports', $request->file('resolution_photo'));

            if ($oldResolutionPath && Storage::disk('public')->exists($oldResolutionPath)) {
                Storage::disk('public')->delete($oldResolutionPath);
            }
        }

        $report->update($data);

        $statusLogBody = __('reports.comments.status_changed_log', [
            'status' => $nextStatus->label(),
        ]);

        if ($request->filled('status_note')) {
            $statusLogBody .= "\n".$request->string('status_note')->toString();
        }

        ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'body' => $statusLogBody,
            'is_status_update' => true,
        ]);

        $report->loadMissing('reporter');
        if ($report->reporter && $report->reporter->id !== $request->user()->id) {
            $report->reporter->notify(
                new ReportStatusUpdatedNotification($report, $nextStatus, $request->user())
            );
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.status_updated', ['status' => $nextStatus->label()]));
    }
}
