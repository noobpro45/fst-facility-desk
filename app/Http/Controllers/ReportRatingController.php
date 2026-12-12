<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRatingRequest;
use App\Models\Report;
use App\Models\ReportRating;
use Illuminate\Http\RedirectResponse;

class ReportRatingController extends Controller
{
    public function store(StoreReportRatingRequest $request, Report $report): RedirectResponse
    {
        ReportRating::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'rating' => $request->integer('rating'),
            'feedback' => $request->filled('feedback')
                ? $request->string('feedback')->toString()
                : null,
        ]);

        return redirect()
            ->route('reports.show', $report)
            ->with('status', __('reports.messages.rating_submitted'));
    }
}
