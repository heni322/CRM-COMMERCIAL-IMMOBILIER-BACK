<?php

namespace App\Http\Resources\UserResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // if(isset($this->roles[0]->name))
        // {
            return [
                ...parent::toArray($request),
                'role' => (isset($this->roles[0])) ?$this->roles[0]->name : null
            ];
        // }
        // return parent::toArray($request);
    }
}
