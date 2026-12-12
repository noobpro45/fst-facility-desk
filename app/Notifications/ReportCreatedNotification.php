<?php

namespace App\Notifications;

use App\Models\Report;
use App\Models\User;
use Illuminate\Notifications\Notification;

class ReportCreatedNotification extends Notification
{
    public function __construct(
        public readonly Report $report,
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
            'type' => 'report_created',
            'report_id' => $this->report->id,
            'ticket_code' => $this->report->ticket_code,
            'title' => $this->report->title,
            'actor_name' => $this->actor->name,
        ];
    }
}
