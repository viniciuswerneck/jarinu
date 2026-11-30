<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Notifier;

class AdminNotifier
{
    public static function notify(Notification $notification): void
    {
        $admins = User::query()->where('role', UserRole::SUPER_ADMIN)->get();

        if ($admins->isNotEmpty()) {
            Notifier::send($admins, $notification);
        }
    }
}
