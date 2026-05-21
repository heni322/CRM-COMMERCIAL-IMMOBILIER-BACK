<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PClientCategory extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'entitled',
        'description'
    ];


    public function prices(): HasMany
    {
        return $this->hasMany(DPropertyPrice::class);
    }
    public function clients(): HasMany
    {
        return $this->hasMany(DClient::class);
    }

}
