<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    public function update(User $user, Business $business): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $business->responsibles()->whereKey($user->id)->exists();
    }
}
