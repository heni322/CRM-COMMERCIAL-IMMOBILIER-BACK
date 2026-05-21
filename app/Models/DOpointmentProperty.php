<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DOpointmentProperty extends Model
{
    use HasFactory , Filterable;

    protected $fillable = [
        'd_property_id',
        'd_opointment_id',
    ];
}
