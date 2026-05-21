<?php

namespace App\Services\PStateServices;

use App\Http\Resources\PStatResources\PStateCollection;
use App\Http\Resources\PStatResources\PStateResource;
use App\Models\PState;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class PStateService
{

    public function createState(array $data, PState $stateModel)
    {
        return $stateModel::create($data);
    }


    public function editState(PState $state, array $data)
    {
        return $state->update($data);
    }


    public function deleteState(PState $state): void
    {
        $state->delete();
    }


    public function getStateById(int $id, PState $stateModel)
    {
        return $stateModel::where('id', $id)->first();
    }

    public function getStates(PState $stateModel, $request)
    {
        return new PStateCollection(
            getRecords(
            $stateModel,
            $request->all()
        ),
        );
    }
    public function getStatesByModel(PState $stateModel, $array, $state)
    {
        return $stateModel::whereIn('model', $array)->get();
    }
}
