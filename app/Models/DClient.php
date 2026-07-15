<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DClient extends Model

{

    use HasFactory, Filterable, SoftDeletes;

    protected $fillable = [
        'name',
        'civility',
        'email',
        'reference',
        'active',
        'state',
        'contact',
        'phone_number_1',
        'phone_number_2',
        'address',
        'city',
        'zip_code',
        'p_client_category_id',
        'p_client_type_id',
        'p_client_type_people_id',
        'identifier_number',
        'identifier_date',
        'contact_number',
        'commercial_id',
    ];

    public function clientCategory(): BelongsTo
    {
        return $this->belongsTo(PClientCategory::class, 'p_client_category_id', 'id');
    }

    public function clientType(): BelongsTo
    {
        return $this->belongsTo(PClientType::class, 'p_client_type_id', 'id');
    }

    public function clientTypePerson(): BelongsTo
    {
        return $this->belongsTo(PClientTypePeople::class, 'p_client_type_people_id', 'id');
    }
    public function commercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commercial_id', 'id');
    }


    public function historics(): HasMany
    {
        return $this->hasMany(DClientHistory::class);
    }

    public function appointments()
    {
        return $this->hasMany(DOpointment::class);
    }
    public function documents()
    {
        return $this->morphMany(DDocument::class, 'documentable');
    }
}
