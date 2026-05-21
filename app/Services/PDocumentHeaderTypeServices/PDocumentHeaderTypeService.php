<?php

namespace App\Services\PDocumentHeaderTypeServices;

use App\Http\Resources\PDocumentHeaderTypeResources\PDocumentHeaderTypeCollection;
use App\Http\Resources\PDocumentHeaderTypeResources\PDocumentHeaderTypeResource;
use App\Models\PDocumentHeaderType;

class PDocumentHeaderTypeService
{

    public function createPDocumentHeaderType(array $data, PDocumentHeaderType $PDocumentHeaderTypeModel)
    {
       return $PDocumentHeaderTypeModel::create($data);
    }


    public function editPDocumentHeaderType(PDocumentHeaderType $PDocumentHeaderType, array $data)
    {
        return $PDocumentHeaderType->update($data);
    }


    public function deletePDocumentHeaderType(PDocumentHeaderType $PDocumentHeaderType): void
    {
        $PDocumentHeaderType->delete();
    }


    public function getPDocumentHeaderTypeById(int $id, PDocumentHeaderType $PDocumentHeaderTypeModel)
    {
        return $PDocumentHeaderTypeModel::where('id', $id)->first();
    }

    public function getPDocumentHeaderTypes(PDocumentHeaderType $PDocumentHeaderTypeModel, $request)
    {
        return
            getRecords(
            $PDocumentHeaderTypeModel,
            $request->all()
        );
    }


}
