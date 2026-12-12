<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $record = $request->user()
            ->notifications()
            ->findOrFail($notification);

        if ($record->read_at === null) {
            $record->markAsRead();
        }

        if ($request->boolean('redirect_to_report') && ! empty($record->data['report_id'])) {
            return redirect()->route('reports.show', $record->data['report_id']);
        }

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()
            ->unreadNotifications
            ->markAsRead();

        return back()->with('status', __('ui.notifications.marked_all_read'));
    }
}
