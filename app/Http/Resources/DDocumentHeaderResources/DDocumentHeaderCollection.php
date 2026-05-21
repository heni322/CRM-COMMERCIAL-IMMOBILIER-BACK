<?php

namespace App\Http\Resources\DDocumentHeaderResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DDocumentHeaderCollection extends ResourceCollection
{
    /**
     * FIX #2: Previously returned raw $this->collection, bypassing
     * DDocumentHeaderResource. DDocumentHeader has DB columns AND relations all
     * named state, nature, step — Eloquent silently overwrites the integers with
     * objects. Wrapping with DDocumentHeaderResource::collection() ensures
     * getRawOriginal() runs for every item in list responses.
     */
    public function toArray(Request $request): array
    {
        if ($request->boolean('paginated')) {
            return [
                "current_page" => $this->currentPage(),
                "data"         => DDocumentHeaderResource::collection($this->collection),
                "last_page"    => $this->lastPage(),
                "links"        => $this->links(),
                "per_page"     => $this->perPage(),
                "total"        => $this->total(),
            ];
        }
        return parent::toArray($request);
    }
}
