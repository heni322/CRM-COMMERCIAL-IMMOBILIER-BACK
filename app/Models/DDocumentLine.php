<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DDocumentLine extends Model
{
    use HasFactory ,Filterable;
    protected $fillable = [
        'd_document_header_id',
        'd_property_id',
        'designation_article',
        'qte',
        'price_unitaire_HT',
        'discount',
        'price_unitaire_HTNet',
        'amount_TVA',
        'price_unitaire_TTC',
        'amount_HT',
        'amount_HTNet',
        'amount_TVA',
        'amount_TTC',
        'comment',
        'lotiss_fees',
        'trustee_fees',
        'folder_fees',
        'lawyer_fees',
        'others_fees',
        'cpf',
        'registration_fees',
        // 'registration_fees_compl',
        'project_name',
        'total_fees',
        'reference_property',
        'entitled_property',
        'line_parent_id'
    ];

    public function documentHeader(): BelongsTo
    {
        return $this->belongsTo(DDocumentHeader::class,'d_document_header_id','id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(DProperty::class,'d_property_id','id');
    }

    public function parkingLine(): BelongsTo
    {
        return $this->belongsTo(DDocumentLine::class,'line_parent_id','id');
    }

}
