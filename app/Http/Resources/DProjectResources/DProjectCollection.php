<?php

namespace App\Http\Resources\DProjectResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DProjectCollection extends ResourceCollection
{
    /**
     * FIX #1: Previously returned raw $this->collection, bypassing DProjectResource.
     * DProject has both a DB column `state` (int) and a relation `state()`.
     * Eloquent's relationsToArray() overwrites the raw integer after attributesToArray(),
     * so the front-end was receiving the full PState object instead of the integer.
     * Wrapping with DProjectResource::collection() ensures getRawOriginal('state')
     * runs for every item.
     */
    public function toArray(Request $request): array
    {
        if ($request->boolean('paginated')) {
            return [
                "current_page" => $this->currentPage(),
                "data"         => DProjectResource::collection($this->collection),
                "last_page"    => $this->lastPage(),
                "links"        => $this->links(),
                "per_page"     => $this->perPage(),
                "total"        => $this->total(),
            ];
        }
        return parent::toArray($request);
    }
}
