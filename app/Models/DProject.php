<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DProject extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'entitled',
        'description',
        'floors_number',
        'city',
        'zip_code',
        'reference',
        'address',
        'state',
        'availability',
        'lotiss_fees',
        'trustee_fees',
        'folder_fees',
        'lawyer_fees',
        'others_fees',
        'tf_number'
    ];

    // FIX N+1: Remove 'count_blocs' and 'count_properties' from $appends.
    // Previously each accessor fired an individual COUNT query per row — a classic
    // N+1 problem. Use withCount(['blocs', 'properties']) in DProjectService instead,
    // which resolves both counts in a single subquery joined to the main paginated query.
    // The frontend accesses them as blocs_count and properties_count (Laravel convention).
    protected $appends = [];

    public function documents()
    {
        return $this->morphMany(DDocument::class, 'documentable');
    }

    public function images()
    {
        return $this->morphMany(DImage::class, 'imageable');
    }

    public function blocs(): HasMany
    {
        return $this->hasMany(DBloc::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(DProperty::class);
    }

    /**
     * Renamed from state() to stateInfo() to eliminate the column/relation
     * name collision. Eloquent's relationsToArray() runs after attributesToArray()
     * and silently overwrites the raw integer state column value with the PState
     * object when both share the same name.
     */
    public function stateInfo(): BelongsTo
    {
        return $this->belongsTo(PState::class, 'state', 'state');
    }
}