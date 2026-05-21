<?php

namespace App\Observers;

use App\Models\DImage;
use Illuminate\Support\Facades\Storage;

class DImageObserver
{

    /**
     * Handle the DImage "creating" event.
     */
    public function creating(DImage $DImage): void
    {
        //
    }


    /**
     * Handle the DImage "created" event.
     */
    public function created(DImage $DImage): void
    {
        //
    }

    /**
     * Handle the DImage "updated" event.
     */
    public function updated(DImage $DImage): void
    {
        //
    }


    public function deleting(DImage $DImage): void
    {
        Storage::delete($DImage->path);
    }

    /**
     * Handle the DImage "deleted" event.
     */
    public function deleted(DImage $DImage): void
    {

    }

    /**
     * Handle the DImage "restored" event.
     */
    public function restored(DImage $DImage): void
    {
        //
    }

    /**
     * Handle the DImage "force deleted" event.
     */
    public function forceDeleted(DImage $DImage): void
    {
        //
    }
}
