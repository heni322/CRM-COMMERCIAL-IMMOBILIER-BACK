<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DPropertyHistoty extends Model
{
    use HasFactory , Filterable;
    protected $fillable = [
        'entitled',
        'description',
        'documentable',
        'color',
        'creator',
        'property',
        'd_property_id',
        'icon'
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(DProperty::class,'d_property_id','id');
    }


}
