<?php

namespace App\Enums;

enum BusinessCorrectionStatus: string
{
    case PENDING = 'pending';
    case RESOLVED = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Aberta',
            self::RESOLVED => 'Resolvida',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::RESOLVED => 'bg-green-50 text-green-700 ring-green-200',
        };
    }
}
