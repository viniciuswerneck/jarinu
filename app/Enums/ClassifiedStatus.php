<?php

namespace App\Enums;

enum ClassifiedStatus: string
{
    case PENDING = 'pending';
    case PUBLISHED = 'published';
    case PAUSED = 'paused';
    case REJECTED = 'rejected';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Em análise',
            self::PUBLISHED => 'Publicado',
            self::PAUSED => 'Pausado',
            self::REJECTED => 'Recusado',
            self::CLOSED => 'Encerrado',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::PUBLISHED => 'bg-green-50 text-green-700 ring-green-200',
            self::PAUSED => 'bg-sky-50 text-sky-700 ring-sky-200',
            self::REJECTED => 'bg-red-50 text-red-700 ring-red-200',
            self::CLOSED => 'bg-slate-100 text-slate-600 ring-slate-200',
        };
    }
}
