<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PPiece extends Model
{
    use HasFactory;

    protected $fillable = [
        'entitled',
    ];

    protected $table = 'p_pieces';

    public $timestamps = false;


    protected $primaryKey = 'entitled';
    protected $keyType = 'string';
    public $incrementing = false;
}
