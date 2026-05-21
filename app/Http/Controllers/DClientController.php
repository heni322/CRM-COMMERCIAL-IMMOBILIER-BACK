<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDClientRequest;
use App\Http\Requests\UpdateDClientRequest;
use App\Http\Resources\DClientResources\DClientCollection;
use App\Http\Resources\DClientResources\DClientResource;
use App\Http\Resources\DOpointmentResources\DOpointmentCollection;
use App\Http\Resources\DOpointmentResources\DOpointmentResource;
use App\Models\DClient;
use App\Services\DClientServices\DClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DClientController extends Controller
{
    private DClientService $DClientService;
    private DClient $DClientModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Client non trouvé.";

    public function __construct(DClientService $DClientService)
    {
        $this->DClientService = $DClientService;
        $this->DClientModel = new DClient();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $clients =  $this->DClientService
            ->getDClients($this->DClientModel, $request);
        return response()->json(
            new DClientCollection($clients)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDClientRequest $request): JsonResponse
    {
        $DClient = $this->DClientService
            ->createDClient($request->validated(), $this->DClientModel);
        return response()->json([
            'message' => "Client a été créé avec succès.",
            'data' => new DClientResource($DClient)
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);

        if (!$DClient) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DClientResource($DClient));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDClientRequest $request, int $id): JsonResponse
    {
        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClient) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DClientService->editDClient($DClient, $request->validated());

        return response()->json([
            'message' => "Client a été modifié avec succée.",
            'data' =>  new DClientResource($DClient)
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {

        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClient) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DClientService->deleteDClient($DClient);
        return response()->json(['message' => "Client a été supprimé avec succée."], 202);
    }

    public function getClientAppointments($id)
    {
        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClient) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $appointments = $this->DClientService->clientAppointments($id);
        return new DOpointmentCollection($appointments);
    }

    public function getClientDocuments($id)
    {
        $DClinet = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClinet) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        return response()->json($DClinet->documents);
    }

    public function addClientDocuments(Request $request, $id)
    {
        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClient) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DClientService->addClientDocument($DClient, $request->file('files'));
        return response()->json(['message' => "Document ajouté avec succée."], 201);
    }

    public function deleteClientDocument($id)
    {
        $this->DClientService->deleteClientDocument($id);
        return response()->json(['message' => "Document supprimé avec succée."], 202);
    }

    public function disableClient($id)
    {
        $DClient = $this->DClientService
            ->getDClientById($id, $this->DClientModel);
        if (!$DClient) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DClientService->disableDClient($DClient);
        return response()->json(['message' => "Action terminer avec succée."], 202);
    }
}
