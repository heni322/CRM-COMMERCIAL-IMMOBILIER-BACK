<?php

namespace App\Services\DImageServices;

use App\Exceptions\ModelCreationException;
use App\Http\Resources\DImageResources\DImageCollection;
use App\Http\Resources\DImageResources\DImageResource;
use App\Models\DImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DImageService
{
    public function createDImage($file,$model)
    {
        try {
            DB::beginTransaction();
            $modelClassName = class_basename($model);
            [$name, $path] = $this->uploadFile($file, $modelClassName. '/' . $model->entitled.'/images');
            $DImage= new  DImage([
                'path' => $name,
                'name' => $path,
                'user_id' => auth()->user()->id
            ]);
            $model->images()->save($DImage);
            DB::commit();
        return $DImage;
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            throw new ModelCreationException("Une erreur inattendue s'est produite.");
        }
    }


    public function editDImage($DImage, array $data)
    {
        $DImage->update($data);
    }


    public function deleteDImage($DImage): void
    {
        $DImage->delete();
    }


    public function getDImageById(int $id, DImage $DImageModel)
    {
        return $DImageModel::where('id', $id)->first();
    }

    public function getDImages(DImage $DImageModel, $request)
    {
            return getRecords(
            $DImageModel,
            $request->all()
            );
    }

    public function uploadFile($file, string $path): mixed
    {

        if ($file) {

            $fileName = $file->hashName();
            $path = Storage::disk('local')->putFileAs(
                $path,
                $file,
                $fileName,
                'private'
            );

            return [$file->getClientOriginalName(), $path];
        }

        return null;
    }

}
