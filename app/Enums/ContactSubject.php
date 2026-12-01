<?php

namespace App\Enums;

enum ContactSubject: string
{
    case QUESTION = 'duvida';
    case SUGGESTION = 'sugestao';
    case PROBLEM = 'problema';
    case BUSINESS = 'empresa';
    case EVENT = 'evento';
    case PRESS = 'imprensa';
    case OTHER = 'outro';

    public function label(): string
    {
        return match ($this) {
            self::QUESTION => 'Dúvida',
            self::SUGGESTION => 'Sugestão',
            self::PROBLEM => 'Problema no site',
            self::BUSINESS => 'Minha empresa no guia',
            self::EVENT => 'Divulgar evento',
            self::PRESS => 'Imprensa/parcerias',
            self::OTHER => 'Outro',
        };
    }
}
