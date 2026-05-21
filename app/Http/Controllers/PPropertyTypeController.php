<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePPropertyTypeRequest;
use App\Http\Requests\UpdatePPropertyTypeRequest;
use App\Http\Resources\PPropertyTypeResources\PPropertyTypeCollection;
use App\Http\Resources\PPropertyTypeResources\PPropertyTypeResource;
use App\Models\PPropertyType;
use App\Services\PPropertyTypeServices\PPropertyTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PPropertyTypeController extends Controller
{
    private PPropertyTypeService $PPropertyTypeService;
    private PPropertyType $PPropertyTypeModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "type de bien non trouvé.";

    public function __construct(PPropertyTypeService $PPropertyTypeService)
    {
        $this->PPropertyTypeService = $PPropertyTypeService;
        $this->PPropertyTypeModel = new PPropertyType();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $propertyTypes =  $this->PPropertyTypeService
            ->getPropertyTypes($this->PPropertyTypeModel, $request);

            return response()->json(
                new PPropertyTypeCollection($propertyTypes)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePPropertyTypeRequest $request): JsonResponse
    {
        $PPropertyType = $this->PPropertyTypeService
            ->createPropertyType($request->validated(), $this->PPropertyTypeModel);
        return response()->json([
            'message' => "Type de bien a été créé avec succès.",
            'data' => new PPropertyTypeResource($PPropertyType)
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
        $PPropertyType = $this->PPropertyTypeService
            ->getPropertyTypeById($id, $this->PPropertyTypeModel);

        if (!$PPropertyType) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PPropertyTypeResource($PPropertyType));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePPropertyTypeRequest $request, int $id): JsonResponse
    {
        $PPropertyType = $this->PPropertyTypeService
            ->getPropertyTypeById($id, $this->PPropertyTypeModel);
        if (!$PPropertyType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PPropertyTypeService->editPropertyType($PPropertyType, $request->validated());

        return response()->json([
            'message' => "Type de bien a été modifié avec succée.",
            'data' =>  new PPropertyTypeResource($PPropertyType)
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

        $PPropertyType = $this->PPropertyTypeService
            ->getPropertyTypeById($id, $this->PPropertyTypeModel);

        if (!$PPropertyType) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PPropertyTypeService->deletePropertyType($PPropertyType);

        return response()->json(['message' => "Type de bien a été supprimé avec succée."], 202);
    }
}
