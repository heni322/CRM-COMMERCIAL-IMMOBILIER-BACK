<?php

namespace App\Http\Resources\DDocumentHeaderResources;

use App\Http\Resources\DDocumentLineResources\DDocumentLineCollection;
use App\Http\Resources\DDocumentLineResources\DDocumentLineResource;
use App\Models\DDocumentHeader;
use App\Models\DDocumentLine;
use App\Models\PPreference;
use App\Services\DDocumentHeaderServices\DDocumentHeaderService;
use App\Services\DDocumentServices\DDocumentService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DDocumentHeaderResource extends JsonResource
{
    /**
     * FIX #2: DDocumentHeader has DB columns AND BelongsTo relations all named
     * state, nature, and step. Eloquent's relationsToArray() overwrites each
     * integer column with the relation object. We use getRawOriginal() to restore
     * the raw integers and expose the objects under distinct _data keys.
     * The relations have been renamed to stateInfo/natureInfo/stepInfo on the model.
     */
    public function toArray(Request $request)
    {
        $contract = $this->resource;

        if ($request->input('type') == 1) {
            $columnsToFormat = [
                'amount_total_negative',
                'amount_HT_total',
                'amount_discount',
                'amount_HTNet_total',
                'amount_TVA_total',
                'amount_TTC_total',
                'amount_NetaPayer',
                'amount_TVA',
                'amount_total',
                'total_fees'
            ];
            foreach ($columnsToFormat as $column) {
                if (isset($contract->$column)) {
                    $contract->$column = round($contract->$column, PPreference::first()->pluck('round')[0]);
                }
            }
            $contractService = new DDocumentHeaderService();
            $path = $contractService->getPathOfAnyFileForContract($contract)
                . '/' . $contract->reference . '.json';
            $collectionLine = new DDocumentLineCollection($this->documentLines);
            return [
                'information' => [
                    'id'                    => $this->id,
                    'reference'             => $this->reference,
                    'date_document'         => $this->date_document,
                    'document_parent_id'    => $this->document_parent_id,
                    'amount_total_negative' => $this->amount_total_negative,
                    'amount_HT_total'       => $this->amount_HT_total,
                    'amount_discount'       => $this->amount_discount,
                    'amount_HTNet_total'    => $this->amount_HTNet_total,
                    'amount_TVA_total'      => $this->amount_TVA_total,
                    'amount_TTC_total'      => $this->amount_TTC_total,
                    'amount_NetaPayer'      => $this->amount_NetaPayer,
                    'amount_TVA'            => $this->amount_TVA,
                    'project_ids'           => $this->project_ids,
                    // FIX #2: raw integers restored via getRawOriginal()
                    'step'                  => $this->getRawOriginal('step'),
                    'nature'                => $this->getRawOriginal('nature'),
                    'state'                 => $this->getRawOriginal('state'),
                    'client'                => $this->client,
                    'd_client_id'           => $this->d_client_id,
                    'client_contact'        => $this->client_contact,
                    'transferred'           => $this->transferred,
                    'date_echeance'         => $this->date_echeance,
                    'creator'               => $this->creator,
                    'reference_parent'      => $this->parent->reference ?? null,
                    'type_parent'           => $this->parent->natureDocument->entitled ?? null,
                    'type_document'         => $this->natureDocument->entitled ?? null,
                ],
                'details'  => new DDocumentLineCollection($this->documentLines),
                'total'    => [...$contract->toArray(), "document_lines" => $collectionLine],
                'skeleton' => $contractService->checkContentOfJsonContract($contract, $path),
            ];
        }

        return [
            ...parent::toArray($request),
            // FIX #2: restore raw integers overwritten by Eloquent relation serialisation
            'state'         => $this->getRawOriginal('state'),
            'nature'        => $this->getRawOriginal('nature'),
            'step'          => $this->getRawOriginal('step'),
            'state_data'    => $this->whenLoaded('stateInfo'),
            'nature_data'   => $this->whenLoaded('natureInfo'),
            'step_data'     => $this->whenLoaded('stepInfo'),
            'client'        => $this->client,
            'reference_parent' => $this->parent->reference ?? null,
            'type_parent'      => $this->parent->natureDocument->entitled ?? null,
        ];
    }
}
