<?php

namespace App\Http\Resources\PAppointmentResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PAppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
