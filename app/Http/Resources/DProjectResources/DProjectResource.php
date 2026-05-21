<?php

namespace App\Http\Resources\DProjectResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DProjectResource extends JsonResource
{
    /**
     * FIX #1: Restore the raw integer state column and expose the relation under
     * a distinct key 'state_data'. The relation has been renamed to stateInfo()
     * on the model to prevent the column/relation name collision.
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'state'      => $this->getRawOriginal('state'),
            'state_data' => $this->whenLoaded('stateInfo'),
        ];
    }
}
