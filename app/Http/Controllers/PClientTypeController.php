<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePClientTypeRequest;
use App\Http\Requests\UpdatePClientTypeRequest;
use App\Http\Resources\PClientTypeResources\PClientTypeCollection;
use App\Http\Resources\PClientTypeResources\PClientTypeResource;
use App\Models\PClientType;
use App\Services\PClientTypeServices\PClientTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PClientTypeController extends Controller
{
    private PClientTypeService $PClientTypeService;
    private PClientType $PClientTypeModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Type client non trouvé.";

    public function __construct(PClientTypeService $PClientTypeService)
    {
        $this->PClientTypeService = $PClientTypeService;
        $this->PClientTypeModel = new PClientType();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $clientCategories = $this->PClientTypeService
            ->getPClientTypes($this->PClientTypeModel, $request);
                        return response()->json(
                new PClientTypeCollection($clientCategories)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePClientTypeRequest $request): JsonResponse
    {
        $PClientType = $this->PClientTypeService
            ->createPClientType($request->validated(), $this->PClientTypeModel);
        return response()->json([
            'message' => "Type client a été créé avec succès.",
            'data' => $PClientType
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
        $PClientType = $this->PClientTypeService
            ->getPClientTypeById($id, $this->PClientTypeModel);

        if (!$PClientType) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PClientTypeResource($PClientType));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePClientTypeRequest $request, int $id): JsonResponse
    {
        $PClientType = $this->PClientTypeService
            ->getPClientTypeById($id, $this->PClientTypeModel);
        if (!$PClientType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientTypeService->editPClientType($PClientType, $request->validated());

        return response()->json([
            'message' => "Type client a été modifié avec succée.",
            'data' =>  new PClientTypeResource($PClientType)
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

        $PClientType = $this->PClientTypeService
            ->getPClientTypeById($id, $this->PClientTypeModel);

        if (!$PClientType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientTypeService->deletePClientType($PClientType);

        return response()->json(['message' => "Type client a été supprimé avec succée."], 202);
    }
}
