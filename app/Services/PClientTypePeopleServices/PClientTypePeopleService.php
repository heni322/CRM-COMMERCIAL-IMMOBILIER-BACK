<?php

namespace App\Services\PClientTypePeopleServices;

use App\Models\PClientTypePeople;

class PClientTypePeopleService
{

    public function createPClientTypePeople(array $data, PClientTypePeople $PClientTypePeopleModel)
    {
        return $PClientTypePeopleModel::create($data);
    }


    public function editPClientTypePeople(PClientTypePeople $PClientTypePeople, array $data)
    {
        return $PClientTypePeople->update($data);
    }


    public function deletePClientTypePeople(PClientTypePeople $PClientTypePeople): void
    {
        $PClientTypePeople->delete();
    }


    public function getPClientTypePeopleById(int $id, PClientTypePeople $PClientTypePeopleModel)
    {
        return $PClientTypePeopleModel::where('id', $id)->first();
    }

    public function getPClientTypePeoples(PClientTypePeople $PClientTypePeopleModel, $request)
    {
        return
            getRecords(
            $PClientTypePeopleModel,
            $request->all()
                );
    }
}
