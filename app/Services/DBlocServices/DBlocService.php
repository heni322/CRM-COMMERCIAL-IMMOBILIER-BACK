<?php

namespace App\Services\DBlocServices;

use App\Http\Resources\DBlocResources\DBlocCollection;
use App\Http\Resources\DBlocResources\DBlocResource;
use App\Models\DBloc;

class DBlocService
{

    public function createDBloc(array $data, DBloc $DBlocModel)
    {
        return $DBlocModel::create($data);
    }


    public function editDBloc(DBloc $DBloc, array $data)
    {
        return $DBloc->update($data);
    }


    public function deleteDBloc(DBloc $DBloc): void
    {
        $DBloc->delete();
    }


    public function getDBlocById(int $id, DBloc $DBlocModel)
    {
        return $DBlocModel::where('id', $id)->first();

    }

    public function getDBlocs(DBloc $DBlocModel, $request)
    {
        return
            getRecords(
            $DBlocModel,
            $request->all()
        );
    }
    public function getProjectBlocs(DBloc $DBlocModel,$idProject)
    {
        return $DBlocModel::where('d_project_id', $idProject)->get();
    }
}
