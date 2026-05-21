<?php

namespace App\Services\PPropertyTypeServices;

use App\Http\Resources\PPropertyTypeResources\PPropertyTypeCollection;
use App\Http\Resources\PPropertyTypeResources\PPropertyTypeResource;
use App\Models\PPropertyType;

class PPropertyTypeService
{

    public function createPropertyType(array $data, PPropertyType $PropertyTypeModel)
    {
        return $PropertyTypeModel::create($data);
    }


    public function editPropertyType(PPropertyType $PropertyType, array $data)
    {
        return $PropertyType->update($data);
    }


    public function deletePropertyType(PPropertyType $PropertyType): void
    {
        $PropertyType->delete();
    }


    public function getPropertyTypeById(int $id, PPropertyType $PropertyTypeModel)
    {
        return $PropertyTypeModel::where('id', $id)->first();
    }

    public function getPropertyTypes(PPropertyType $PropertyTypeModel, $request)
    {
        return
            getRecords(
            $PropertyTypeModel,
            $request->all()
        );
    }
}
