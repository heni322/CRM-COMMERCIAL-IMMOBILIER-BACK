<?php

namespace App\Http\Resources\DBlocResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DBlocResource extends JsonResource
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
