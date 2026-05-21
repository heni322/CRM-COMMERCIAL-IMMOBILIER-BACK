<?php

namespace App\Services\PAppointmentTypeServices;

use App\Http\Controllers\PAppointmentTypeController;
use App\Http\Resources\PAppointmentResources\PAppointmentCollection;
use App\Http\Resources\PAppointmentResources\PAppointmentResource;
use App\Models\PAppointmentType;

class PAppointmentTypeService
{

    public function createPAppointmentType(array $data, PAppointmentType $PAppointmentTypeModel)
    {
        return $PAppointmentTypeModel::create($data);
    }


    public function editPAppointmentType(PAppointmentType $PAppointmentType, array $data)
    {
        return $PAppointmentType->update($data);
    }


    public function deletePAppointmentType(PAppointmentType $PAppointmentType): void
    {
        $PAppointmentType->delete();
    }


    public function getPAppointmentTypeById(int $id, PAppointmentType $PAppointmentTypeModel)
    {
        return $PAppointmentTypeModel::where('id', $id)->first();
    }

    public function getPAppointmentTypes(PAppointmentType $PAppointmentTypeModel, $request)
    {
        return new PAppointmentCollection(
            getRecords(
            $PAppointmentTypeModel,
            $request->all()
        ),
        );
    }
}
