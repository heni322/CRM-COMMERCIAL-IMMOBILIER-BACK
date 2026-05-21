<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDBlocRequest;
use App\Http\Requests\UpdateDBlocRequest;
use App\Http\Resources\DBlocResources\DBlocCollection;
use App\Http\Resources\DBlocResources\DBlocResource;
use App\Models\DBloc;
use App\Models\DProject;
use App\Services\DBlocServices\DBlocService;
use App\Services\DProjectServices\DProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DBlocController extends Controller
{
    private DBlocService $DBlocService;
    private DBloc $DBlocModel;
    private DProject $DProjectModel;

    const PROPERTY_NOT_FOUND_MESSAGE = "Bloc non trouvé.";

    public function __construct(DBlocService $DBlocService)
    {
        $this->DBlocService = $DBlocService;
        $this->DBlocModel = new DBloc();
        $this->DProjectModel = new DProject();

    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $blocs = $this->DBlocService
            ->getDBlocs($this->DBlocModel, $request);
            return response()->json(
                new DBlocCollection($blocs)
           );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDBlocRequest $request): JsonResponse
    {
        $DBloc = $this->DBlocService
            ->createDBloc($request->validated(), $this->DBlocModel);
        return response()->json([
            'message' => "Bloc a été créé avec succès.",
            'data' => new DBlocResource($DBloc)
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
        $DBloc = $this->DBlocService
            ->getDBlocById($id, $this->DBlocModel);

        if (!$DBloc) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DBlocResource($DBloc));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDBlocRequest $request, int $id): JsonResponse
    {
        $DBloc = $this->DBlocService
            ->getDBlocById($id, $this->DBlocModel);
        if (!$DBloc) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DBlocService->editDBloc($DBloc, $request->validated());

        return response()->json([
            'message' => "Bloc a été modifié avec succée.",
            'data' =>  new DBlocResource($DBloc)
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

        $DBloc = $this->DBlocService
            ->getDBlocById($id, $this->DBlocModel);

        if (!$DBloc) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DBlocService->deleteDBloc($DBloc);

        return response()->json(['message' => "Bloc a été supprimé avec succée."], 202);
    }

    public function projectblocs($id): JsonResponse
    {
        $DProject = (new DProjectService())->getDProjectById($id, $this->DProjectModel);
        if (!$DProject) {
            return response()->json(['message' => "Projet non trouvé."], 404);
        }
        $blocs = $this->DBlocService->getProjectBlocs($this->DBlocModel,$id);
        return response()->json(new DBlocResource($blocs));
    }

}
