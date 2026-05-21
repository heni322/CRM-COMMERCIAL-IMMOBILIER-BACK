<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PNature extends Model
{
    use HasFactory, Filterable;
    const DATE_CAST = 'datetime:d-m-Y H:i';
    const ARRAY_CAST = 'array';

    protected $fillable = [
        'nature',
        'entitled',
        'description',
        'model',
        'color',
        'icon',
    ];

    protected $casts = [
        'created_at' => self::DATE_CAST,
        'updated_at' => self::DATE_CAST,
    ];
}
