<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.status.'.$this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-800 border-amber-200',
            self::InProgress => 'bg-sky-50 text-sky-800 border-sky-200',
            self::Resolved => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Rejected => 'bg-rose-50 text-rose-800 border-rose-200',
        };
    }

    public function dotClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-500',
            self::InProgress => 'bg-sky-600',
            self::Resolved => 'bg-emerald-600',
            self::Rejected => 'bg-rose-600',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Pending => in_array($next, [self::InProgress, self::Rejected], true),
            self::InProgress => in_array($next, [self::Resolved, self::Rejected], true),
            self::Resolved, self::Rejected => false,
        };
    }
}
