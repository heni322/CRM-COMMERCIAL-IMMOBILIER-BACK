<?php

namespace App\Observers;

use App\Models\PPermissionRole;
use App\Models\PRole;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserObserver
{

    /**
     * Handle the User "creating" event.
     */
    public function creating(User $User): void
    {
        // $currentPiece = getTypeUser($User);
        // $User->state = 0;
        // $User->reference = getNextReference(
        //     $currentPiece?->type,
        //     $User   
        // );
    }


    /**
     * Handle the User "created" event.
     */
    public function created(User $User): void
    {
        // $role = Role::where('name', getTypeUser($User)?->type)->first();
        // $User->assignRole($role);
        // $pRole = PRole::where('name', getTypeUser($User)?->type)->first();
        // $rolePermission = PPermissionRole::where('p_role_id',$pRole->id)->pluck('spatie_permission_id');
        // $User->givePermissionTo($rolePermission);

    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $User): void
    {
        //
    }


    public function deleting(User $User): void
    {
        // $path = 'Clients/' . $User?->reference;
        // if (Storage::exists($path)) {

        //     Storage::deleteDirectory($path);
        // }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $User): void
    {

    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $User): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $User): void
    {
        //
    }
}
