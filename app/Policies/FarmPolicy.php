<?php

namespace App\Policies;

use App\Models\Farm;
use App\Models\User;

class FarmPolicy
{
    /**
     * Determine whether the user can view any farms.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isFarmer();
    }

    /**
     * Determine whether the user can view the farm.
     */
    public function view(User $user, Farm $farm): bool
    {
        return $user->isAdmin() || $farm->user_id === $user->id;
    }

    /**
     * Determine whether the user can create farms.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isFarmer();
    }

    /**
     * Determine whether the user can update the farm.
     */
    public function update(User $user, Farm $farm): bool
    {
        return $user->isAdmin() || $farm->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the farm.
     */
    public function delete(User $user, Farm $farm): bool
    {
        return $user->isAdmin() || $farm->user_id === $user->id;
    }
}
