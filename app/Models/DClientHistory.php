<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DClientHistory extends Model
{
    use HasFactory,  Filterable;

    protected $fillable = [
        'entitled',
        'description',
        'documentable',
        'color',
        'creator',
        'property',
        'd_client_id',
        'icon'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(DClient::class,'d_client_id','id');
    }


}
