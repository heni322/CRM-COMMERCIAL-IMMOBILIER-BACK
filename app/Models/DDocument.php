<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DDocument extends Model
{
    use HasFactory, Filterable;

    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_VALIDE = 'valide';
    const STATUS_REFUSE = 'refuse';
    const STATUS_EN_COURS = 'en_cours';

    const STATUSES = [
        self::STATUS_EN_ATTENTE,
        self::STATUS_VALIDE,
        self::STATUS_REFUSE,
        self::STATUS_EN_COURS,
    ];

    protected $fillable = [
        'name',
        'description',
        'documentable',
        'user_id',
        'path',
        'documentable_type',
        'documentable_id',
        'status'
    ];

    protected $appends =
    [
        'assets_file'
    ];

    public function documentable()
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getAssetsFileAttribute()
    {
        $fileName = $this->name;
        $url = asset('files/document/' . $this->id);
        return $url;
    }
}
