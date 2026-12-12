<?php

namespace App\Enums;

enum ReportPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return __('enums.priority.'.$this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-slate-100 text-slate-700 border-slate-200',
            self::Medium => 'bg-blue-50 text-blue-800 border-blue-200',
            self::High => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Urgent => 'bg-rose-50 text-rose-800 border-rose-200',
        };
    }
}
