<?php

namespace App\Enums;

enum BusinessReviewStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Em análise',
            self::APPROVED => 'Aprovada',
            self::REJECTED => 'Recusada',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::APPROVED => 'bg-green-50 text-green-700 ring-green-200',
            self::REJECTED => 'bg-red-50 text-red-700 ring-red-200',
        };
    }
}
