<?php

namespace App\Http\Resources\DOpointmentResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DOpointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
                'id' => $this->id,
                'title' => $this->entitled,
                'description' => $this->description,
                'd_client_id' => $this->d_client_id,
                'p_appointment_type_id' => $this->p_appointment_type_id,
                'd_document_header_id' => $this->amount_HTNet_total,
                'start' => $this->start_date,
                'end' => $this->end_date,
                'state' => $this->state,
                'properties' => $this->properties,
                'backgroundColor' => $this->stateAppointment->background_color,
                'appointment_type' => $this->appointmentType
        ];
    }
}
