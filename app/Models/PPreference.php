<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PPreference extends Model
{
    use HasFactory , Filterable;
    protected $fillable = [
        'smtp', 
        'tva',
        'warning_notification',
        'pagination',
        'devise',
        'sigle_devise',
        'round'
    ];
}
