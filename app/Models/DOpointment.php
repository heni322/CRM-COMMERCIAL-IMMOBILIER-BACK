<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DOpointment extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'entitled',
        'description',
        'p_appointment_type_id',
        'd_document_header_id',
        'start_date',
        'end_date',
        'state',
        'd_client_id',
        'background_color'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(DClient::class,'d_client_id','id');
    }

    public function appointmentType(): BelongsTo
    {
        return $this->belongsTo(PAppointmentType::class,'p_appointment_type_id','id');
    }
    public function document(): BelongsTo
    {
        return $this->belongsTo(DDocumentHeader::class,'d_document_header_id','id');
    }
    public function properties()
    {
        return $this->belongsToMany(DOpointment::class, 'd_opointment_properties')
            ->withTimestamps();
    }

    public function stateAppointment(): BelongsTo
    {
        return $this->belongsTo(PState::class,'state','state');
    }


}
