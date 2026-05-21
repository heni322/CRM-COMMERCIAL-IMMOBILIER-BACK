<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DDocumentHeader extends Model
{
    use HasFactory, Filterable;
    const ARRAY_CAST = 'array';
    protected $fillable = [
        'reference',
        'num_piece',
        'creator_id',
        'd_client_id',
        'state',
        'document_parent_id',
        'date_document',
        'amount_total_negative',
        'amount_HT_total',
        'amount_discount',
        'amount_HTNet_total',
        'amount_TVA_total',
        'amount_TTC_total',
        'amount_NetaPayer',
        'amount_TVA',
        'payed',
        'file_path',
        'comment',
        'object',
        'nature',
        'step',
        'project_ids',
        'total_fees',
        'amount_total',
        'date_echeance',
        'client_contact',
        'transferred',
        'date_desistement',
        "commercial_id"
    ];
    protected $casts = [
        'project_ids' => self::ARRAY_CAST,
    ];

    public function documents()
    {
        return $this->morphMany(DDocument::class, 'documentable');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(DClient::class, 'd_client_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    /**
     * FIX #2: Renamed state()/nature()/step() to stateInfo()/natureInfo()/stepInfo()
     * to eliminate the triple column/relation name collision.
     * Eloquent's relationsToArray() runs after attributesToArray() and silently
     * overwrites each integer column with the related object, breaking filters and
     * frontend comparisons that expect raw integers.
     */
    public function stateInfo(): BelongsTo
    {
        return $this->belongsTo(PState::class, 'state', 'state');
    }

    public function natureInfo(): BelongsTo
    {
        return $this->belongsTo(PNature::class, 'nature', 'nature');
    }

    public function stepInfo(): BelongsTo
    {
        return $this->belongsTo(PDocumentStep::class, 'step', 'step');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(DDocumentHeader::class, 'document_parent_id', 'id');
    }

    public function documentLines(): HasMany
    {
        return $this->hasMany(DDocumentLine::class);
    }

    public function natureDocument(): BelongsTo
    {
        return $this->belongsTo(PNature::class, 'nature', 'nature');
    }
}
