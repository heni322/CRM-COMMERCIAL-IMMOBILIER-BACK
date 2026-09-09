<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DProperty extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'entitled',
        'description',
        'd_project_id',
        'd_bloc_id',
        'p_property_type_id',
        'p_usage_type_id',
        'surface',
        'covered_surface',
        'selling_price',
        'various_price',
        'm_price',
        'floor',
        'piece_number',
        'state',
        'reference',
        // FIX: 'number' was declared fillable but d_properties has no such column.
        // It broke every ModelFilter search() (SQLSTATE 42S22 - 1054). If the
        // business really needs a bien number, add a migration for it first,
        // then re-add it here.
    ];

    protected $hidden = [
        'various_price'
    ];

    public function documents()
    {
        return $this->morphMany(DDocument::class, 'documentable');
    }

    public function images()
    {
        return $this->morphMany(DImage::class, 'imageable');
    }

    public function bloc(): BelongsTo
    {
        return $this->belongsTo(DBloc::class,'d_bloc_id','id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(DProject::class,'d_project_id','id');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(DPropertyPrice::class);
    }

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PPropertyType::class,'p_property_type_id','id');
    }

    public function usageType(): BelongsTo
    {
        return $this->belongsTo(PPropertyType::class,'p_usage_type_id','id');
    }

    /**
     * Renamed from state() to stateInfo() to avoid collision with the `state`
     * database column. When the relation and column share the same name,
     * Eloquent's relationsToArray() silently overwrites the raw integer column
     * value with the PState object during serialisation.
     */
    public function stateInfo(): BelongsTo
    {
        return $this->belongsTo(PState::class, 'state', 'state');
    }

    public function documentLines(): HasMany
    {
        return $this->hasMany(DDocumentLine::class);
    }

    public function historics(): HasMany
    {
        return $this->hasMany(DPropertyHistoty::class);
    }

    public function appointments()
    {
        return $this->belongsToMany(DOpointment::class, 'd_opointment_properties')
            ->withTimestamps();
    }
}
