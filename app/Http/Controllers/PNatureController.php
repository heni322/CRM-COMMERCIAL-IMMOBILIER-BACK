<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePNatureRequest;
use App\Http\Requests\UpdatePNatureRequest;
use App\Http\Resources\PNatureResources\PNatureCollection;
use App\Http\Resources\PNatureResources\PNatureResource;
use App\Models\PNature;
use App\Services\PNatureServices\PNatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PNatureController extends Controller
{
    private PNatureService $PNatureService;
    private PNature $PNatureModel;
    const Nature_NOT_FOUND_MESSAGE = "Nature non trouvé.";

    public function __construct(PNatureService $PNatureService)
    {
        $this->PNatureService = $PNatureService;
        $this->PNatureModel = new PNature();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $Natures = $this->PNatureService
            ->getNatures($this->PNatureModel, $request);
            return response()->json(
                new PNatureCollection($Natures)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePNatureRequest $request): JsonResponse
    {
        $PNature = $this->PNatureService
            ->createNature($request->validated(), $this->PNatureModel);
        return response()->json([
            'message' => "Nature a été créé avec succès.",
            'data' => new PNatureResource($PNature)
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
        $PNature = $this->PNatureService
            ->getNatureById($id, $this->PNatureModel);

        if (!$PNature) {
            return response()->json(['message' => self::Nature_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PNatureResource($PNature));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePNatureRequest $request, int $id): JsonResponse
    {
        $PNature = $this->PNatureService
            ->getNatureById($id, $this->PNatureModel);
        if (!$PNature) {

            return response()->json(['message' => self::Nature_NOT_FOUND_MESSAGE], 404);
        }

        $this->PNatureService->editNature($PNature, $request->validated());

        return response()->json([
            'message' => "Nature a été modifié avec succée.",
            'data' =>  new PNatureResource($PNature)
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

        $PNature = $this->PNatureService
            ->getNatureById($id, $this->PNatureModel);

        if (!$PNature) {

            return response()->json(['message' => self::Nature_NOT_FOUND_MESSAGE], 404);
        }

        $this->PNatureService->deleteNature($PNature);

        return response()->json(['message' => "Nature a été supprimé avec succée."], 202);
    }
    public function NatureBymodel($Nature)
    {
        return response()->json($this->PNatureService->getNaturesByModel($this->PNatureModel, ['model' => $Nature],$Nature));
    }
}
