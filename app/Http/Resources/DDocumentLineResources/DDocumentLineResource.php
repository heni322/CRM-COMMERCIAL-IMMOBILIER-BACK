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
            'qte',
        ];

        // PPreference::first() was queried once per formatted column, per line
        // (19 queries x N lines). One lookup is enough.
        $round = PPreference::first()?->round ?? 2;

        foreach ($columnsToFormat as $column) {
            if (isset($item->$column)) {
                $item->$column = round($item->$column, $round);
            }
        }

        $property = $this->property;

        return [
            ...$item->toArray(),

            // Null-safe: a line whose property was deleted no longer 500s the
            // whole document detail screen.
            'property_type' => $property?->propertyType?->entitled,

            // Compact payload so the document detail screen can show a thumbnail
            // and link through to the bien. Eager-loaded in
            // DDocumentHeaderService::getDDocumentHeaderById() - do not lazy-load here.
            'property' => $property ? [
                'id'        => $property->id,
                'entitled'  => $property->entitled,
                'reference' => $property->reference,
                'surface'   => $property->surface,
                'state'     => $property->getRawOriginal('state'),
                'image'     => $property->images->first()?->assets_file,
            ] : null,

            'parking' => $this->parkingLine,
        ];
    }
}
