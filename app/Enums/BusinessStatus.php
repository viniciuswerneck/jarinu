<?php

namespace App\Enums;

enum BusinessStatus: string
{
    case PUBLISHED = 'published';
    case DRAFT = 'draft';
    case REJECTED = 'rejected';
    case INACTIVE = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::PUBLISHED => 'Publicada',
            self::DRAFT => 'Rascunho',
            self::REJECTED => 'Recusada',
            self::INACTIVE => 'Inativa',
        };
    }
}
