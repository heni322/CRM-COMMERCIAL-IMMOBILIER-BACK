<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePUsageTypeRequest;
use App\Http\Requests\UpdatePUsageTypeRequest;
use App\Http\Resources\PUsageTypeResources\PUsageTypeCollection;
use App\Http\Resources\PUsageTypeResources\PUsageTypeResource;
use App\Models\PUsageType;
use App\Services\PUsageTypeServices\PUsageTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PUsageTypeController extends Controller
{
    private PUsageTypeService $PUsageTypeService;
    private PUsageType $PUsageTypeModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "type de usage non trouvé.";

    public function __construct(PUsageTypeService $PUsageTypeService)
    {
        $this->PUsageTypeService = $PUsageTypeService;
        $this->PUsageTypeModel = new PUsageType();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $usageTypes = $this->PUsageTypeService
            ->getPUsageTypes($this->PUsageTypeModel, $request);
            return response()->json(
                new PUsageTypeCollection($usageTypes)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePUsageTypeRequest $request): JsonResponse
    {
        $PUsageType = $this->PUsageTypeService
            ->createPUsageType($request->validated(), $this->PUsageTypeModel);
        return response()->json([
            'message' => "Type de usage a été créé avec succès.",
            'data' => new PUsageTypeResource($PUsageType)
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
        $PUsageType = $this->PUsageTypeService
            ->getPUsageTypeById($id, $this->PUsageTypeModel);

        if (!$PUsageType) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PUsageTypeResource($PUsageType));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePUsageTypeRequest $request, int $id): JsonResponse
    {
        $PUsageType = $this->PUsageTypeService
            ->getPUsageTypeById($id, $this->PUsageTypeModel);
        if (!$PUsageType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PUsageTypeService->editPUsageType($PUsageType, $request->validated());

        return response()->json([
            'message' => "Type de usage a été modifié avec succée.",
            'data' =>  new PUsageTypeResource($PUsageType)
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

        $PUsageType = $this->PUsageTypeService
            ->getPUsageTypeById($id, $this->PUsageTypeModel);

        if (!$PUsageType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PUsageTypeService->deletePUsageType($PUsageType);

        return response()->json(['message' => "Type de usage a été supprimé avec succée."], 202);
    }
}
