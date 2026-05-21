<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DDocumentEcheance extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'p_type_echeance_id',
        'amount',
        'd_document_header_id',
        'date_echeance',
        'percentage',
        'pre_contract',
        'bank',
        'reference'
    ];

    public function documentHeader(): BelongsTo
    {
        return $this->belongsTo(DDocumentHeader::class,'d_document_header_id','id');
    }

    public function typeEcheance(): BelongsTo
    {
        return $this->belongsTo(PTypeEcheance::class,'p_type_echeance_id','id');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(PBankList::class,'bank','entitled');
    }



}
