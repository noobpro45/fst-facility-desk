<?php

namespace App\Notifications;

use App\Models\Report;
use App\Models\ReportComment;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ReportCommentedNotification extends Notification
{
    public function __construct(
        public readonly Report $report,
        public readonly ReportComment $comment,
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
            'type' => 'report_commented',
            'report_id' => $this->report->id,
            'ticket_code' => $this->report->ticket_code,
            'title' => $this->report->title,
            'comment_id' => $this->comment->id,
            'excerpt' => Str::limit($this->comment->body, 80),
            'actor_name' => $this->actor->name,
        ];
    }
}
