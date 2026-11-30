<?php

namespace App\Enums;

enum BusinessPostType: string
{
    case PROMOTION = 'promotion';
    case NEWS = 'news';
    case NOTICE = 'notice';

    public function label(): string
    {
        return match ($this) {
            self::PROMOTION => 'Promoção',
            self::NEWS => 'Novidade',
            self::NOTICE => 'Aviso',
        };
    }
}
