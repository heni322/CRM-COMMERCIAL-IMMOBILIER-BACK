<?php

namespace App\Services\PClientTypeServices;

use App\Models\PClientType;

class PClientTypeService
{

    public function createPClientType(array $data, PClientType $PClientTypeModel)
    {
        return $PClientTypeModel::create($data);
    }


    public function editPClientType(PClientType $PClientType, array $data)
    {
        return $PClientType->update($data);
    }


    public function deletePClientType(PClientType $PClientType): void
    {
        $PClientType->delete();
    }


    public function getPClientTypeById(int $id, PClientType $PClientTypeModel)
    {
        return $PClientTypeModel::where('id', $id)->first();
    }

    public function getPClientTypes(PClientType $PClientTypeModel, $request)
    {
        return
            getRecords(
            $PClientTypeModel,
            $request->all()
                );
    }
}
