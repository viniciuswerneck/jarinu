<?php

namespace App\Support;

class WhatsApp
{
    public static function url(?string $number, ?string $message = null): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $number);

        if (strlen($digits) < 10) {
            return null;
        }

        if (strlen($digits) <= 11) {
            $digits = '55'.$digits;
        }

        return 'https://wa.me/'.$digits.($message ? '?text='.rawurlencode($message) : '');
    }
}
