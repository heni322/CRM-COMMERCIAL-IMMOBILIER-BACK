<?php

namespace App\Observers;

use App\Models\DProperty;
use App\Models\PPermissionRole;
use App\Services\DPropertyServices\DPropertyService;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DPropertyObserver
{

    /**
     * Handle the DProperty "creating" event.
     */
    public function creating(DProperty $DProperty): void
    {
        $DProperty->reference = getNextReference(
            'property'
        );
    }


    /**
     * Handle the DProperty "created" event.
     */
    public function created(DProperty $DProperty): void
    {
        //
    }

    /**
     * Handle the DProperty "updated" event.
     */
    public function updated(DProperty $DProperty): void
    {
        //
    }


    public function deleting(DProperty $DProperty): void
    {
        // $path = 'Clients/' . $DProperty?->reference;
        // if (Storage::exists($path)) {

        //     Storage::deleteDirectory($path);
        // }
    }

    /**
     * Handle the DProperty "deleted" event.
     */
    public function deleted(DProperty $DProperty): void
    {

    }

    /**
     * Handle the DProperty "restored" event.
     */
    public function restored(DProperty $DProperty): void
    {
        //
    }

    /**
     * Handle the DProperty "force deleted" event.
     */
    public function forceDeleted(DProperty $DProperty): void
    {
        //
    }
}
