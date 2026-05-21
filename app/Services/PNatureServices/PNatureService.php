<?php

namespace App\Services\PNatureServices;

use App\Http\Resources\PNatureResources\PNatureCollection;
use App\Http\Resources\PNatureResources\PNatureResource;
use App\Models\PNature;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class PNatureService
{

    public function createNature(array $data, PNature $NatureModel)
    {
        return $NatureModel::create($data);
    }


    public function editNature(PNature $Nature, array $data)
    {
        return $Nature->update($data);
    }


    public function deleteNature(PNature $Nature): void
    {
        $Nature->delete();
    }


    public function getNatureById(int $id, PNature $NatureModel)
    {
        return $NatureModel::where('id', $id)->first();
    }

    public function getNatures(PNature $NatureModel, $request)
    {
        $natures = $NatureModel->filter($request->all());
        return $natures->get();
    }
    public function getNaturesByModel(PNature $NatureModel, $array, $Nature)
    {
        return $NatureModel::whereIn('model', $array)->get();
    }
}
