<?php

namespace App\Policies;

use App\Models\Kost;
use App\Models\User;

class KostPolicy
{
    /**
     * Determine whether the user can view the kost.
     */
    public function view(User $user, Kost $kost): bool
    {
        return $user->id === $kost->user_id;
    }

    /**
     * Determine whether the user can create kost.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the kost.
     */
    public function update(User $user, Kost $kost): bool
    {
        return $user->id === $kost->user_id;
    }

    /**
     * Determine whether the user can delete the kost.
     */
    public function delete(User $user, Kost $kost): bool
    {
        return $user->id === $kost->user_id;
    }
}
