<?php

namespace App\Services\DDocumentServices;

use App\Http\Resources\DDocumentResources\DDocumentCollection;
use App\Http\Resources\DDocumentResources\DDocumentResource;
use App\Models\DDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\ModelCreationException;


class DDocumentService
{
    public function createDDocument($file,$model)
    {
        try {
            DB::beginTransaction();
            $modelClassName = class_basename($model);
            [$name, $path] = $this->uploadFile($file, $modelClassName. '/' . $model->entitled.'/documents');
            $DDocument= new  DDocument([
                'path' => $path,
                'name' => $name,
                'user_id' => auth()->user()->id
            ]);
            $model->documents()->save($DDocument);

            DB::commit();

        return $DDocument;
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            throw new ModelCreationException("Une erreur inattendue s'est produite.");
        }
    }


    public function editDDocument($DDocument, array $data)
    {
        $DDocument->update($data);
    }


    public function deleteDDocument($DDocument): void
    {
        $DDocument->delete();
    }


    public function getDDocumentById(int $id, DDocument $DDocumentModel)
    {
        return $DDocumentModel::where('id', $id)->first();
    }

    public function getDDocuments(DDocument $DDocumentModel, $request)
    {
            return getRecords(
            $DDocumentModel,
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
