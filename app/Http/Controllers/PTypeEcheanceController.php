<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePTypeEcheanceRequest;
use App\Http\Requests\UpdatePTypeEcheanceRequest;
use App\Models\PTypeEcheance;
use App\Services\PTypeEcheanceServices\PTypeEcheanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PTypeEcheanceController extends Controller
{
    private PTypeEcheanceService $PTypeEcheanceService;
    private PTypeEcheance $PTypeEcheanceModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "type d'échéance non trouvé.";

    public function __construct(PTypeEcheanceService $PTypeEcheanceService)
    {
        $this->PTypeEcheanceService = $PTypeEcheanceService;
        $this->PTypeEcheanceModel = new PTypeEcheance();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $types = $this->PTypeEcheanceService
            ->getPTypeEcheances($this->PTypeEcheanceModel, $request);
            return response()->json(
               $types
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePTypeEcheanceRequest $request): JsonResponse
    {
        $PTypeEcheance = $this->PTypeEcheanceService
            ->createPTypeEcheance($request->validated(), $this->PTypeEcheanceModel);
        return response()->json([
            'message' => "Type de usage a été créé avec succès.",
            'data' => $PTypeEcheance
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
        $PTypeEcheance = $this->PTypeEcheanceService
            ->getPTypeEcheanceById($id, $this->PTypeEcheanceModel);

        if (!$PTypeEcheance) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json($PTypeEcheance);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePTypeEcheanceRequest $request, int $id): JsonResponse
    {
        $PTypeEcheance = $this->PTypeEcheanceService
            ->getPTypeEcheanceById($id, $this->PTypeEcheanceModel);
        if (!$PTypeEcheance) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PTypeEcheanceService->editPTypeEcheance($PTypeEcheance, $request->validated());

        return response()->json([
            'message' => "Type de usage a été modifié avec succée.",
            'data' =>  $PTypeEcheance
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

        $PTypeEcheance = $this->PTypeEcheanceService
            ->getPTypeEcheanceById($id, $this->PTypeEcheanceModel);

        if (!$PTypeEcheance) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PTypeEcheanceService->deletePTypeEcheance($PTypeEcheance);

        return response()->json(['message' => "Type de usage a été supprimé avec succée."], 202);
    }
}
