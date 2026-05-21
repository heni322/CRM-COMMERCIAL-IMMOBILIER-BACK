<?php

namespace App\Services\DOpointmentServices;

use App\Models\DOpointment;
use Exception;

class DOpointmentService
{

    public function createDOpointment(array $data, DOpointment $DOpointmentModel)
    {
        $appointment =  $DOpointmentModel::create($data + ['state'=>10]);
        if(isset($data['list_properties']))
        {
            $this->attachProperties($data['list_properties'],$appointment);
        }
        return $appointment;
    }

    public function attachProperties($list,$appointment)
    {
        foreach($list as $property)
        {
            $array[] = [
                "d_property_id" => $property
            ];

        }
        $appointment->properties()->attach($array);
    }
    public function editDOpointment(DOpointment $DOpointment, array $data)
    {
        return $DOpointment->update($data);
    }


    public function deleteDOpointment(DOpointment $DOpointment): void
    {
        $DOpointment->delete();
    }


    public function getDOpointmentById(int $id, DOpointment $DOpointmentModel)
    {
        return $DOpointmentModel::where('id', $id)->first();
    }

    public function getDOpointments(DOpointment $DOpointmentModel, $request)
    {
        return
            getRecords(
            $DOpointmentModel,
            $request->all()
        );
    }

    public function changeState($appointment,$state)
    {
        $appointment->update([
            'state' => $state
        ]);
        return true;
    }

}
