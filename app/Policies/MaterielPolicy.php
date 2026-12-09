<?php

namespace App\Policies;

use App\Models\Materiel;
use App\Models\User;

class MaterielPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Materiel $materiel): bool
    {
        return $materiel->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Materiel $materiel): bool
    {
        return $materiel->user_id === $user->id;
    }
}
