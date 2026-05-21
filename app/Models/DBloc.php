<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DBloc extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'entitled',
        'description',
        'd_project_id'
    ];

    protected $appends =
    [
        'count_properties'
    ];

    public function getCountPropertiesAttribute()
    {
        return  DProperty::where('d_bloc_id',$this->id)->count();
    }


    public function project(): BelongsTo
    {
        return $this->belongsTo(DProject::class, 'd_project_id', 'id');
    }

    public function properties(): HasMany
    {
        return $this->hasMany(DProperty::class);
    }
}
