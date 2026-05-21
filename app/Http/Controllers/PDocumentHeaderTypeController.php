<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePDocumentHeaderTypeRequest;
use App\Http\Requests\UpdatePDocumentHeaderTypeRequest;
use App\Http\Resources\PDocumentHeaderTypeResources\PDocumentHeaderTypeCollection;
use App\Http\Resources\PDocumentHeaderTypeResources\PDocumentHeaderTypeResource;
use App\Models\PDocumentHeaderType;
use App\Services\PDocumentHeaderTypeServices\PDocumentHeaderTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PDocumentHeaderTypeController extends Controller
{
    private PDocumentHeaderTypeService $PDocumentHeaderTypeService;
    private PDocumentHeaderType $PDocumentHeaderTypeModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Type de document non trouvé.";

    public function __construct(PDocumentHeaderTypeService $PDocumentHeaderTypeService)
    {
        $this->PDocumentHeaderTypeService = $PDocumentHeaderTypeService;
        $this->PDocumentHeaderTypeModel = new PDocumentHeaderType();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $documentTypes = $this->PDocumentHeaderTypeService
            ->getPDocumentHeaderTypes($this->PDocumentHeaderTypeModel, $request);
                return response()->json(
                new PDocumentHeaderTypeCollection($documentTypes)
                );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePDocumentHeaderTypeRequest $request): JsonResponse
    {
        $PDocumentHeaderType = $this->PDocumentHeaderTypeService
            ->createPDocumentHeaderType($request->validated(), $this->PDocumentHeaderTypeModel);
        return response()->json([
            'message' => "Type de document a été créé avec succès.",
            'data' =>new PDocumentHeaderTypeResource($PDocumentHeaderType)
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
        $PDocumentHeaderType = $this->PDocumentHeaderTypeService
            ->getPDocumentHeaderTypeById($id, $this->PDocumentHeaderTypeModel);

        if (!$PDocumentHeaderType) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PDocumentHeaderTypeResource($PDocumentHeaderType));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePDocumentHeaderTypeRequest $request, int $id): JsonResponse
    {
        $PDocumentHeaderType = $this->PDocumentHeaderTypeService
            ->getPDocumentHeaderTypeById($id, $this->PDocumentHeaderTypeModel);
        if (!$PDocumentHeaderType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PDocumentHeaderTypeService->editPDocumentHeaderType($PDocumentHeaderType, $request->validated());

        return response()->json([
            'message' => "Type de document a été modifié avec succée.",
            'data' =>  new PDocumentHeaderTypeResource($PDocumentHeaderType)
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

        $PDocumentHeaderType = $this->PDocumentHeaderTypeService
            ->getPDocumentHeaderTypeById($id, $this->PDocumentHeaderTypeModel);

        if (!$PDocumentHeaderType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PDocumentHeaderTypeService->deletePDocumentHeaderType($PDocumentHeaderType);

        return response()->json(['message' => "Type de document a été supprimé avec succée."], 202);
    }
}
