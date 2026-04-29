<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the role of the model.
     */
    public function updateRole(User $currentUser, User $targetUser): bool
    {
        // Regla 1: Nadie puede quitarle el rol al propio Administrador Principal (ni él mismo, para no quedarse fuera por error)
        if ($targetUser->hasRole('Administrador')) {
            return false;
        }

        // Regla 2: Solo el Administrador puede cambiar roles a los demás
        return $currentUser->hasRole('Administrador');
    }
}
