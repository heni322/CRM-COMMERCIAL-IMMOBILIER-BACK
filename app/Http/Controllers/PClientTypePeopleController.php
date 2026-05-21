<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePClientTypePeopleRequest;
use App\Http\Requests\UpdatePClientTypePeopleRequest;
use App\Http\Resources\PClientTypePeopleResources\PClientTypePeopleCollection;
use App\Http\Resources\PClientTypePeopleResources\PClientTypePeopleResource;
use App\Models\PClientTypePeople;
use App\Services\PClientTypePeopleServices\PClientTypePeopleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PClientTypePeopleController extends Controller
{
    private PClientTypePeopleService $PClientTypePeopleService;
    private PClientTypePeople $PClientTypePeopleModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Type client non trouvé.";

    public function __construct(PClientTypePeopleService $PClientTypePeopleService)
    {
        $this->PClientTypePeopleService = $PClientTypePeopleService;
        $this->PClientTypePeopleModel = new PClientTypePeople();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $clientCategories = $this->PClientTypePeopleService
            ->getPClientTypePeoples($this->PClientTypePeopleModel, $request);
                        return response()->json(
                $clientCategories
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePClientTypePeopleRequest $request): JsonResponse
    {
        $PClientTypePeople = $this->PClientTypePeopleService
            ->createPClientTypePeople($request->validated(), $this->PClientTypePeopleModel);
        return response()->json([
            'message' => "Type client a été créé avec succès.",
            'data' => $PClientTypePeople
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
        $PClientTypePeople = $this->PClientTypePeopleService
            ->getPClientTypePeopleById($id, $this->PClientTypePeopleModel);

        if (!$PClientTypePeople) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json($PClientTypePeople);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePClientTypePeopleRequest $request, int $id): JsonResponse
    {
        $PClientTypePeople = $this->PClientTypePeopleService
            ->getPClientTypePeopleById($id, $this->PClientTypePeopleModel);
        if (!$PClientTypePeople) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientTypePeopleService->editPClientTypePeople($PClientTypePeople, $request->validated());

        return response()->json([
            'message' => "Type client a été modifié avec succée.",
            'data' =>  $PClientTypePeople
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

        $PClientTypePeople = $this->PClientTypePeopleService
            ->getPClientTypePeopleById($id, $this->PClientTypePeopleModel);

        if (!$PClientTypePeople) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientTypePeopleService->deletePClientTypePeople($PClientTypePeople);

        return response()->json(['message' => "Type client a été supprimé avec succée."], 202);
    }
}
