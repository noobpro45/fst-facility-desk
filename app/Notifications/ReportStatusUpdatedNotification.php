<?php

namespace App\Notifications;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Illuminate\Notifications\Notification;

class ReportStatusUpdatedNotification extends Notification
{
    public function __construct(
        public readonly Report $report,
        public readonly ReportStatus $newStatus,
        public readonly User $actor,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'status_updated',
            'report_id' => $this->report->id,
            'ticket_code' => $this->report->ticket_code,
            'title' => $this->report->title,
            'status' => $this->newStatus->value,
            'actor_name' => $this->actor->name,
        ];
    }
}
