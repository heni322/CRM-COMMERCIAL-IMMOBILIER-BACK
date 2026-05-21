<?php

namespace App\Http\Resources\DPropertyResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DPropertyCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * BUG FIX: $request->boolean('paginated') always returned null because HTTP query
     * parameters are NOT accessible as object properties on the Request object.
     * Must use $request->input() or $request->boolean() to read query strings.
     *
     * Before: $request->boolean('paginated')  → always null → always returned flat array
     *         → frontend got { data: [...] } with no pagination meta
     *         → propertiesData?.total was undefined → "0 sur 0" in pagination
     *
     * After:  $request->boolean('paginated') → correctly reads ?paginated=true
     *         → returns full paginated envelope with current_page, last_page, total
     */
    public function toArray(Request $request): array
    {
        if ($request->boolean('paginated')) {
            return [
                'current_page' => $this->currentPage(),
                'data'         => DPropertyResource::collection($this->collection),
                'last_page'    => $this->lastPage(),
                'links'        => $this->links(),
                'per_page'     => $this->perPage(),
                'total'        => $this->total(),
            ];
        }

        // Non-paginated: return flat array of resources
        return [
            'data' => DPropertyResource::collection($this->collection),
        ];
    }
}
