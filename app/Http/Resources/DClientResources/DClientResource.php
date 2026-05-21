<?php

namespace App\Http\Resources\DClientResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'commercial' => (isset($this->commercial))?$this->commercial->name : null,
            'historics' =>$this->historics
        ];
    }
}
