<?php

namespace App\Policies;

use App\Models\User;

/**
 * Shared rules for lookup lists: everyone may read them, only admins may change them.
 */
abstract class AdminOnlyPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin();
    }
}
