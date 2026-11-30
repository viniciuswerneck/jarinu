<?php

namespace App\Support;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Throwable;

/**
 * Envia o link de verificação na hora, sem deixar uma falha de SMTP virar erro
 * para o usuário: a falha vai para o log e quem chamou decide o que mostrar.
 */
class SendVerificationEmail
{
    public static function to(MustVerifyEmail $user): bool
    {
        try {
            $user->sendEmailVerificationNotification();

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
