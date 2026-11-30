<?php

namespace App\Policies;

use App\Models\Classified;
use App\Models\User;

class ClassifiedPolicy
{
    public function update(User $user, Classified $classified): bool
    {
        return $user->isAdmin() || $classified->user_id === $user->id;
    }

    public function delete(User $user, Classified $classified): bool
    {
        return $this->update($user, $classified);
    }
}
