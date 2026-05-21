<?php

namespace App\Observers;

use App\Models\DDocument;
use Illuminate\Support\Facades\Storage;

class DDocumentObserver
{

    /**
     * Handle the DDocument "creating" event.
     */
    public function creating(DDocument $DDocument): void
    {
        // $DDocument->user_id = auth()->user()->id;
        // $modelClassName = 'App\\Models\\' . $DDocument->documentable_type;
        // if (class_exists($modelClassName)) {
        //     $model = $modelClassName::find($DDocument->documentable_id);
        //     if ($model) {
        //     }
        // }
    }


    /**
     * Handle the DDocument "created" event.
     */
    public function created(DDocument $DDocument): void
    {
        //
    }

    /**
     * Handle the DDocument "updated" event.
     */
    public function updated(DDocument $DDocument): void
    {
        //
    }


    public function deleting(DDocument $DDocument): void
    {
        Storage::delete($DDocument->path);
    }

    /**
     * Handle the DDocument "deleted" event.
     */
    public function deleted(DDocument $DDocument): void
    {

    }

    /**
     * Handle the DDocument "restored" event.
     */
    public function restored(DDocument $DDocument): void
    {
        //
    }

    /**
     * Handle the DDocument "force deleted" event.
     */
    public function forceDeleted(DDocument $DDocument): void
    {
        //
    }
}
