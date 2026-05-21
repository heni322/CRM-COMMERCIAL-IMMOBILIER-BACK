<?php

namespace App\Http\Resources\DDocumentLineResources;

use App\Models\PPreference;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DDocumentLineResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $item = $this->resource;

        $columnsToFormat = [
            'price_unitaire_HT',
            'price_unitaire_HTNet',
            'amount_TVA',
            'price_unitaire_TTC',
            'amount_HT',
            'amount_HTNet',
            'amount_TVA',
            'amount_TTC',
            'lotiss_fees',
            'trustee_fees',
            'folder_fees',
            'lawyer_fees',
            'others_fees',
            'cpf',
            'registration_fees',
            'registration_fees_compl',
            'total_fees',
            'discount',
            'qte'
            ];
        foreach ($columnsToFormat as $column) {
            if (isset($item->$column)) {
                $item->$column = round($item->$column,PPreference::first()->pluck('round')[0]);
            }
        }

        return [...$item->toArray(),
        "property_type" => $this->property->propertyType->entitled,
        "parking" => $this->parkingLine
    ];
    }
}
