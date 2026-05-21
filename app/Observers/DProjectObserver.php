<?php

namespace App\Observers;

use App\Models\DProject;
use App\Models\PPermissionRole;
use App\Services\DProjectServices\DProjectService;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DProjectObserver
{

    /**
     * Handle the DProject "creating" event.
     */
    public function creating(DProject $DProject): void
    {
        $DProject->reference = getNextReference(
            'project'
        );
    }


    /**
     * Handle the DProject "created" event.
     */
    public function created(DProject $DProject): void
    {
        //
    }

    /**
     * Handle the DProject "updated" event.
     */
    public function updated(DProject $DProject): void
    {
        //
    }


    public function deleting(DProject $DProject): void
    {
        // $path = 'Clients/' . $DProject?->reference;
        // if (Storage::exists($path)) {

        //     Storage::deleteDirectory($path);
        // }
    }

    /**
     * Handle the DProject "deleted" event.
     */
    public function deleted(DProject $DProject): void
    {

    }

    /**
     * Handle the DProject "restored" event.
     */
    public function restored(DProject $DProject): void
    {
        //
    }

    /**
     * Handle the DProject "force deleted" event.
     */
    public function forceDeleted(DProject $DProject): void
    {
        //
    }
}
