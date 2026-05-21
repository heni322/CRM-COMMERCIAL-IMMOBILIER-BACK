<?php

namespace App\Services\DClientServices;

use App\Http\Resources\DClientResources\DClientCollection;
use App\Http\Resources\DClientResources\DClientResource;
use App\Models\DClient;
use App\Models\DDocument;
use App\Models\DOpointment;
use App\Services\DDocumentServices\DDocumentService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DClientService
{
    public function createDClient(array $data, DClient $DClientModel)
    {
        $client =  $DClientModel::create([...$data, 'state' => 1]);
        if (isset($data['files'])) {
            $this->addClientDocument($client, $data['files']);
        }
        return $client;
    }


    public function editDClient($DClient, array $data)
    {
        $DClient->update($data);
    }


    public function deleteDClient($DClient): void
    {
        // check if the client has a document or an appointment
        if ($DClient->documents->count() > 0 || $DClient->appointments->count() > 0) {
            throw new \App\Exceptions\ModelDeleteException("Client a des documents ou des rendez-vous");
        }
        $DClient->delete();
    }


    public function getDClientById(int $id, DClient $DClientModel)
    {
        return $DClientModel::where('id', $id)->first();
    }

    public function getDClients(DClient $DClientModel, $request)
    {
        return getRecords(
            $DClientModel,
            $request->all(),
            ['clientCategory', 'clientType']
        );
    }
    public function clientAppointments($id)
    {
        return DOpointment::where('d_client_id', $id)->get();
    }
    public function addClientDocument($client, $files)
    {
        foreach ($files as $file) {
            (new DDocumentService())->createDDocument($file, $client);
        }
    }

    public function disableDClient($DClient)
    {
        $DClient->update(['state' => !$DClient->state]);
    }

    public function deleteClientDocument($id)
    {
        try {
            $document = (new DDocumentService())->getDDocumentById($id, new DDocument());
            Storage::delete($document->path);
            $document->delete();
        } catch (\Throwable $th) {
            throw new \App\Exceptions\ModelDeleteException("Document introuvable");
        }
    }
}
