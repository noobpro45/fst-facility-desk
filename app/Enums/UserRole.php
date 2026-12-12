<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Pelapor = 'pelapor';

    public function label(): string
    {
        return __('enums.role.'.$this->value);
    }

    public function description(): string
    {
        return __('enums.role_desc.'.$this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Petugas => 'bg-blue-50 text-blue-900 border-blue-200',
            self::Pelapor => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
