<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PTVA extends Model
{
    use HasFactory;
    protected $fillable = [
        'tva',
    ];

    protected $primaryKey = 'tva';
}
