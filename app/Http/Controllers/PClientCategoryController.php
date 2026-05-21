<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePClientCategoryRequest;
use App\Http\Requests\UpdatePClientCategoryRequest;
use App\Http\Resources\PClientCategoryResources\PClientCategoryCollection;
use App\Http\Resources\PClientCategoryResources\PClientCategoryResource;
use App\Models\PClientCategory;
use App\Services\PClientCategoryServices\PClientCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PClientCategoryController extends Controller
{
    private PClientCategoryService $PClientCategoryService;
    private PClientCategory $PClientCategoryModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Categorie client non trouvé.";

    public function __construct(PClientCategoryService $PClientCategoryService)
    {
        $this->PClientCategoryService = $PClientCategoryService;
        $this->PClientCategoryModel = new PClientCategory();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $clientCategories = $this->PClientCategoryService
            ->getPClientCategorys($this->PClientCategoryModel, $request);
                        return response()->json(
                new PClientCategoryCollection($clientCategories)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePClientCategoryRequest $request): JsonResponse
    {
        $PClientCategory = $this->PClientCategoryService
            ->createPClientCategory($request->validated(), $this->PClientCategoryModel);
        return response()->json([
            'message' => "Client categorie a été créé avec succès.",
            'data' => $PClientCategory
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
        $PClientCategory = $this->PClientCategoryService
            ->getPClientCategoryById($id, $this->PClientCategoryModel);

        if (!$PClientCategory) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PClientCategoryResource($PClientCategory));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePClientCategoryRequest $request, int $id): JsonResponse
    {
        $PClientCategory = $this->PClientCategoryService
            ->getPClientCategoryById($id, $this->PClientCategoryModel);
        if (!$PClientCategory) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientCategoryService->editPClientCategory($PClientCategory, $request->validated());

        return response()->json([
            'message' => "Client categorie a été modifié avec succée.",
            'data' =>  new PClientCategoryResource($PClientCategory)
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

        $PClientCategory = $this->PClientCategoryService
            ->getPClientCategoryById($id, $this->PClientCategoryModel);

        if (!$PClientCategory) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->PClientCategoryService->deletePClientCategory($PClientCategory);

        return response()->json(['message' => "Client categorie a été supprimé avec succée."], 202);
    }
}
