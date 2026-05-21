<?php

namespace App\Policies;

use App\Models\PTypeEcheance;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PTypeEcheancePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PTypeEcheance $pTypeEcheance): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PTypeEcheance $pTypeEcheance): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PTypeEcheance $pTypeEcheance): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PTypeEcheance $pTypeEcheance): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PTypeEcheance $pTypeEcheance): bool
    {
        //
    }
}
