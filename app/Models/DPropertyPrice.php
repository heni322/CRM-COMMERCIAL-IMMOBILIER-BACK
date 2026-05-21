<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DPropertyPrice extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'selling_price',
        'various_price',
        'p_client_category_id',
        'd_property_id',
        'entitled'
    ];

    protected $hidden = [
        'various_price'
    ];


    public function property(): BelongsTo
    {
        return $this->belongsTo(DProperty::class,'d_proprety_id','id');
    }

    public function clientCategory(): BelongsTo
    {
        return $this->belongsTo(DProject::class,'p_category_client_id','id');
    }
}
