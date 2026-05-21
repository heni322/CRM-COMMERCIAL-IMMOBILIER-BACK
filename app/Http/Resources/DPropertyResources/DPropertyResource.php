<?php

namespace App\Http\Resources\DPropertyResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DPropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     *
     * WHY the explicit state/state_data split:
     *  DProperty had both a DB column called `state` (integer) AND a relationship
     *  also called `state()`. When Eloquent serialises via toArray(), the loaded
     *  relation silently overwrites the column value (relationsToArray() runs after
     *  attributesToArray()). The relation has been renamed to `stateInfo()` on the
     *  model to eliminate the collision. We still call getRawOriginal('state') here
     *  as a safety net, and expose the relation object separately as `state_data`.
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),

            // Always return the raw integer (e.g. 4 = Disponible) regardless of
            // whether the stateInfo relation was eager-loaded.
            'state'      => $this->getRawOriginal('state'),

            // Full PState relation object, available under a distinct key so the
            // frontend can use whichever representation it needs.
            'state_data' => $this->whenLoaded('stateInfo'),

            'historics'     => $this->historics,
            'prices'        => $this->prices,
            'usage_type'    => $this->usageType,
            'property_type' => $this->propertyType,
        ];
    }
}
