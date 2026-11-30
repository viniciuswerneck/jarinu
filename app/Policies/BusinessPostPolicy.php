<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\User;

class BusinessPostPolicy
{
    public function create(User $user, Business $business): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $business->responsibles()->whereKey($user->id)->exists();
    }

    public function update(User $user, BusinessPost $post): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $post->business->responsibles()->whereKey($user->id)->exists();
    }

    public function delete(User $user, BusinessPost $post): bool
    {
        return $this->update($user, $post);
    }
}
