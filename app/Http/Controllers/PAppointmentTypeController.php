<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePAppointmentTypeRequest;
use App\Http\Requests\UpdatePAppointmentTypeRequest;
use App\Http\Resources\PAppointmentResources\PAppointmentCollection;
use App\Http\Resources\PAppointmentResources\PAppointmentResource;
use App\Models\PAppointmentType;
use App\Services\PAppointmentTypeServices\PAppointmentTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PAppointmentTypeController extends Controller
{
    private PAppointmentTypeService $PAppointmentTypeService;
    private PAppointmentType $PAppointmentTypeModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Type de rendez-vous non trouvé.";

    public function __construct(PAppointmentTypeService $PAppointmentTypeService)
    {
        $this->PAppointmentTypeService = $PAppointmentTypeService;
        $this->PAppointmentTypeModel = new PAppointmentType();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $appointmentTypes = $this->PAppointmentTypeService
            ->getPAppointmentTypes($this->PAppointmentTypeModel, $request);

            return response()->json(
                new PAppointmentCollection($appointmentTypes)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePAppointmentTypeRequest $request): JsonResponse
    {
        $PAppointmentType = $this->PAppointmentTypeService
            ->createPAppointmentType($request->validated(), $this->PAppointmentTypeModel);
        return response()->json([
            'message' => "Type de rendez-vous a été créé avec succès.",
            'data' => new PAppointmentResource($PAppointmentType)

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
        $PAppointmentType = $this->PAppointmentTypeService
            ->getPAppointmentTypeById($id, $this->PAppointmentTypeModel);

        if (!$PAppointmentType) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PAppointmentResource($PAppointmentType));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePAppointmentTypeRequest $request, int $id): JsonResponse
    {
        $PAppointmentType = $this->PAppointmentTypeService
            ->getPAppointmentTypeById($id, $this->PAppointmentTypeModel);
        if (!$PAppointmentType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PAppointmentTypeService->editPAppointmentType($PAppointmentType, $request->validated());

        return response()->json([
            'message' => "Type de rendez-vous a été modifié avec succée.",
            'data' =>  new PAppointmentResource($PAppointmentType)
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

        $PAppointmentType = $this->PAppointmentTypeService
            ->getPAppointmentTypeById($id, $this->PAppointmentTypeModel);

        if (!$PAppointmentType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PAppointmentTypeService->deletePAppointmentType($PAppointmentType);

        return response()->json(['message' => "Type de rendez-vous a été supprimé avec succée."], 202);
    }
}
