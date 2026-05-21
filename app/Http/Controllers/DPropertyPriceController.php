<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDPropertyPriceRequest;
use App\Http\Requests\UpdateDPropertyPriceRequest;
use App\Http\Resources\DPropertyPriceResources\DPropertyPriceCollection;
use App\Http\Resources\DPropertyPriceResources\DPropertyPriceResource;
use App\Models\DProperty;
use App\Models\DPropertyPrice;
use App\Services\DPropertyPriceServices\DPropertyPriceService;
use App\Services\DPropertyServices\DPropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DPropertyPriceController extends Controller
{
    private DPropertyPriceService $DPropertyPriceService;

    private DPropertyPrice $DPropertyPriceModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Prix non trouvé.";

    public function __construct(DPropertyPriceService $DPropertyPriceService)
    {
        $this->DPropertyPriceService = $DPropertyPriceService;
        $this->DPropertyPriceModel = new DPropertyPrice();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $propertyPrices =  $this->DPropertyPriceService
            ->getDPropertyPrices($this->DPropertyPriceModel, $request);
            return response()->json(
                new DPropertyPriceCollection($propertyPrices)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDPropertyPriceRequest $request): JsonResponse
    {
        $DPropertyPrice = $this->DPropertyPriceService
            ->createDPropertyPrice($request->validated(), $this->DPropertyPriceModel);
        return response()->json([
            'message' => "Prix a été créé avec succès.",
            'data' => new DPropertyPriceResource($DPropertyPrice)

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
        $DPropertyPrice = $this->DPropertyPriceService
            ->getDPropertyPriceById($id, $this->DPropertyPriceModel);

        if (!$DPropertyPrice) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DPropertyPriceResource($DPropertyPrice));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDPropertyPriceRequest $request, int $id): JsonResponse
    {
        $DPropertyPrice = $this->DPropertyPriceService
            ->getDPropertyPriceById($id, $this->DPropertyPriceModel);
        if (!$DPropertyPrice) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DPropertyPriceService->editDPropertyPrice($DPropertyPrice, $request->validated());

        return response()->json([
            'message' => "Prix a été modifié avec succée.",
            'data' =>  new DPropertyPriceResource($DPropertyPrice)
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

        $DPropertyPrice = $this->DPropertyPriceService
            ->getDPropertyPriceById($id, $this->DPropertyPriceModel);

        if (!$DPropertyPrice) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DPropertyPriceService->deleteDPropertyPrice($DPropertyPrice);

        return response()->json(['message' => "Prix a été supprimé avec succée."], 202);
    }

    public function generatePrices(Request $request,$id): JsonResponse
    {
        $propertyService = new DPropertyService();
        $DProperty = $propertyService->getDPropertyById($id, new DProperty);
        if (!$DProperty) {
            return response()->json(['message' => "Bien non trouvé."], 404);
        }
        $this->DPropertyPriceService->genaratePrices($request->all(),$id);
        return response()->json([
            'message' => "Les Prix ont été créé avec succée."
        ], 200);
    }

}
