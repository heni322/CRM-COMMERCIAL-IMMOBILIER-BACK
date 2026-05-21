<?php

namespace App\Observers;

use App\Models\DClient;
use App\Models\PPermissionRole;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DClientObserver
{

    /**
     * Handle the DClient "creating" event.
     */
    public function creating(DClient $dClient): void
    {
        $dClient->reference = getNextReference(
            'client'
        );
    }


    /**
     * Handle the DClient "created" event.
     */
    public function created(DClient $dClient): void
    {
        //
    }

    /**
     * Handle the DClient "updated" event.
     */
    public function updated(DClient $dClient): void
    {
        //
    }


    public function deleting(DClient $dClient): void
    {
        $path = 'Clients/' . $dClient?->reference;
        if (Storage::exists($path)) {

            Storage::deleteDirectory($path);
        }
    }

    /**
     * Handle the DClient "deleted" event.
     */
    public function deleted(DClient $dClient): void
    {

    }

    /**
     * Handle the DClient "restored" event.
     */
    public function restored(DClient $dClient): void
    {
        //
    }

    /**
     * Handle the DClient "force deleted" event.
     */
    public function forceDeleted(DClient $dClient): void
    {
        //
    }
}
