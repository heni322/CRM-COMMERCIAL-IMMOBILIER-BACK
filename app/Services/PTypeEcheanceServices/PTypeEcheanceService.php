<?php

namespace App\Services\PTypeEcheanceServices;
use App\Models\PTypeEcheance;

class PTypeEcheanceService
{

    public function createPTypeEcheance(array $data, PTypeEcheance $PTypeEcheanceModel)
    {
        return $PTypeEcheanceModel::create($data);
    }


    public function editPTypeEcheance(PTypeEcheance $PTypeEcheance, array $data)
    {
        return $PTypeEcheance->update($data);
    }


    public function deletePTypeEcheance(PTypeEcheance $PTypeEcheance): void
    {
        $PTypeEcheance->delete();
    }


    public function getPTypeEcheanceById(int $id, PTypeEcheance $PTypeEcheanceModel)
    {
        return $PTypeEcheanceModel::where('id', $id)->first();
    }

    public function getPTypeEcheances(PTypeEcheance $PTypeEcheanceModel, $request)
    {
        return
            getRecords(
            $PTypeEcheanceModel,
            $request->all()
        );
    }
}
