<?php

namespace App\Services\PUsageTypeServices;

use App\Http\Resources\PUsageTypeResources\PUsageTypeCollection;
use App\Http\Resources\PUsageTypeResources\PUsageTypeResource;
use App\Models\PUsageType;

class PUsageTypeService
{

    public function createPUsageType(array $data, PUsageType $PUsageTypeModel)
    {
        return $PUsageTypeModel::create($data);
    }


    public function editPUsageType(PUsageType $PUsageType, array $data)
    {
        return $PUsageType->update($data);
    }


    public function deletePUsageType(PUsageType $PUsageType): void
    {
        $PUsageType->delete();
    }


    public function getPUsageTypeById(int $id, PUsageType $PUsageTypeModel)
    {
        return $PUsageTypeModel::where('id', $id)->first();
    }

    public function getPUsageTypes(PUsageType $PUsageTypeModel, $request)
    {
        return new PUsageTypeCollection(
            getRecords(
            $PUsageTypeModel,
            $request->all()
        ),
        );
    }
}
