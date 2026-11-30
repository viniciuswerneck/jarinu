<?php

namespace App\Enums;

enum ContactMessageStatus: string
{
    case NEW = 'new';
    case ANSWERED = 'answered';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Novas',
            self::ANSWERED => 'Respondidas',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::NEW => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::ANSWERED => 'bg-green-50 text-green-700 ring-green-200',
        };
    }
}
