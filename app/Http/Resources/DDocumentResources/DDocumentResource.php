<?php

namespace App\Http\Resources\DDocumentResources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DDocumentResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'path' => $this->path,
            'documentable_type' => $this->documentable_type,
            'documentable_id' => $this->documentable_id,
            'user_id' => $this->user_id,
            'user' => $this->whenLoaded('user', $this->user),
            'assets_file' => $this->assets_file,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
