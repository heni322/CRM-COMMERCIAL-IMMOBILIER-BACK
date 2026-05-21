<?php

namespace App\Observers;

use App\Models\DDocumentHeader;
class DDocumentHeaderObserver
{

    /**
     * Handle the DDocumentHeader "creating" event.
     */
    public function creating(DDocumentHeader $DDocumentHeader): void
    {
        //
    }


    /**
     * Handle the DDocumentHeader "created" event.
     */
    public function created(DDocumentHeader $DDocumentHeader): void
    {
        //
    }

    /**
     * Handle the DDocumentHeader "updated" event.
     */
    public function updated(DDocumentHeader $DDocumentHeader): void
    {
        //
    }


    public function deleting(DDocumentHeader $DDocumentHeader): void
    {
        $path = 'Clients/' . $DDocumentHeader?->reference;
        if (Storage::exists($path)) {

            Storage::deleteDirectory($path);
        }
    }

    /**
     * Handle the DDocumentHeader "deleted" event.
     */
    public function deleted(DDocumentHeader $DDocumentHeader): void
    {

    }

    /**
     * Handle the DDocumentHeader "restored" event.
     */
    public function restored(DDocumentHeader $DDocumentHeader): void
    {
        //
    }

    /**
     * Handle the DDocumentHeader "force deleted" event.
     */
    public function forceDeleted(DDocumentHeader $DDocumentHeader): void
    {
        //
    }
}
