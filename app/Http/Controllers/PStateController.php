<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePStateRequest;
use App\Http\Requests\UpdatePStateRequest;
use App\Http\Resources\PStatResources\PStateCollection;
use App\Http\Resources\PStatResources\PStateResource;
use App\Models\PState;
use App\Services\PStateServices\PStateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class PStateController extends Controller
{
    private PStateService $pStateService;
    private PState $pStateModel;
    const STATE_NOT_FOUND_MESSAGE = "State non trouvé.";

    public function __construct(PStateService $pStateService)
    {
        $this->pStateService = $pStateService;
        $this->pStateModel = new PState();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $states = $this->pStateService
            ->getStates($this->pStateModel, $request);
            return response()->json(
                new PStateCollection($states)
                );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePStateRequest $request): JsonResponse
    {
        $pState = $this->pStateService
            ->createState($request->validated(), $this->pStateModel);
        return response()->json([
            'message' => "State a été créé avec succès.",
            'data' => new PStateResource($pState)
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
        $pState = $this->pStateService
            ->getStateById($id, $this->pStateModel);

        if (!$pState) {
            return response()->json(['message' => self::STATE_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new PStateResource($pState));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePStateRequest $request, int $id): JsonResponse
    {
        $pState = $this->pStateService
            ->getStateById($id, $this->pStateModel);
        if (!$pState) {

            return response()->json(['message' => self::STATE_NOT_FOUND_MESSAGE], 404);
        }

        $this->pStateService->editState($pState, $request->validated());

        return response()->json([
            'message' => "State a été modifié avec succée.",
            'data' =>  new PStateResource($pState)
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

        $pState = $this->pStateService
            ->getStateById($id, $this->pStateModel);

        if (!$pState) {

            return response()->json(['message' => self::STATE_NOT_FOUND_MESSAGE], 404);
        }

        $this->pStateService->deleteState($pState);

        return response()->json(['message' => "State a été supprimé avec succée."], 202);
    }
    public function stateBymodel($state)
    {
        return response()->json($this->pStateService->getStatesByModel($this->pStateModel, ['model' => $state],$state));
    }
}
