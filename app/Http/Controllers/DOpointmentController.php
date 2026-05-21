<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDOpointmentRequest;
use App\Http\Requests\UpdateDOpointmentRequest;
use App\Http\Resources\DOpointmentResources\DOpointmentCollection;
use App\Http\Resources\DOpointmentResources\DOpointmentResource;
use App\Models\DOpointment;
use App\Services\DOpointmentServices\DOpointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DOpointmentController extends Controller
{
    private DOpointmentService $DOpointmentService;

    private DOpointment $DOpointmentModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Rendez-vous non trouvé.";

    public function __construct(DOpointmentService $DOpointmentService)
    {
        $this->DOpointmentService = $DOpointmentService;
        $this->DOpointmentModel = new DOpointment();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $propertyPrices =  $this->DOpointmentService
            ->getDOpointments($this->DOpointmentModel, $request);
            return response()->json(
                new DOpointmentCollection($propertyPrices)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDOpointmentRequest $request): JsonResponse
    {
        $DOpointment = $this->DOpointmentService
            ->createDOpointment($request->validated(), $this->DOpointmentModel);
        return response()->json([
            'message' => "Rendez-vous a été créé avec succès.",
            'data' => new DOpointmentResource($DOpointment)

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
        $DOpointment = $this->DOpointmentService
            ->getDOpointmentById($id, $this->DOpointmentModel);

        if (!$DOpointment) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DOpointmentResource($DOpointment));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDOpointmentRequest $request, int $id): JsonResponse
    {
        $DOpointment = $this->DOpointmentService
            ->getDOpointmentById($id, $this->DOpointmentModel);
        if (!$DOpointment) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DOpointmentService->editDOpointment($DOpointment, $request->validated());

        return response()->json([
            'message' => "Rendez-vous a été modifié avec succée.",
            'data' =>  new DOpointmentResource($DOpointment)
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

        $DOpointment = $this->DOpointmentService
            ->getDOpointmentById($id, $this->DOpointmentModel);

        if (!$DOpointment) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DOpointmentService->deleteDOpointment($DOpointment);

        return response()->json(['message' => "Rendez-vous a été supprimé avec succée."], 202);
    }

    public function changeAppointmentState(Request $request,$id)
    {
        $request->validate([
            "state" => 'required|exists:p_states,state'
        ]);
        $appointment = $this->DOpointmentService
            ->getDOpointmentById($id, $this->DOpointmentModel);
        if (!$appointment) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DOpointmentService->changeState($appointment,$request->input('state'));
        return response()->json(['message' => "Rendez-vous a été modifié avec succée."], 202);
    }


}
