<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDPropertyRequest;
use App\Http\Requests\UpdateDPropertyRequest;
use App\Http\Resources\DPropertyResources\DPropertyCollection;
use App\Http\Resources\DPropertyResources\DPropertyResource;
use App\Models\DProject;
use App\Models\DProperty;
use App\Services\DProjectServices\DProjectService;
use App\Services\DPropertyServices\DPropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DPropertyController extends Controller
{
    private DPropertyService $DPropertyService;
    private DProjectService $DProjectService;
    private DProperty $DPropertyModel;
    private DProject $DProjectModel;

    const PROPERTY_NOT_FOUND_MESSAGE = "Bien non trouvé.";

    public function __construct(DPropertyService $DPropertyService, DProjectService $DProjectService)
    {
        $this->DPropertyService = $DPropertyService;
        $this->DPropertyModel = new DProperty();
        $this->DProjectModel = new DProject();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $properties =  $this->DPropertyService
            ->getDPropertys($this->DPropertyModel, $request);
            return response()->json(
            new DPropertyCollection($properties)
            );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDPropertyRequest $request): JsonResponse
    {
        $DProperty = $this->DPropertyService
            ->createDProperty($request->validated(), $this->DPropertyModel);
        return response()->json([
            'message' => "Bien a été créé avec succès.",
            'data' => new DPropertyResource($DProperty)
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
        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);

        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DPropertyResource($DProperty));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDPropertyRequest $request, int $id): JsonResponse
    {
        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);
        if (!$DProperty) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DPropertyService->editDProperty($DProperty, $request->validated());

        return response()->json([
            'message' => "Bien a été modifié avec succée.",
            'data' =>  new DPropertyResource($DProperty)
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

        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);

        if (!$DProperty) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DPropertyService->deleteDProperty($DProperty);

        return response()->json(['message' => "Bien a été supprimé avec succée."], 202);
    }

    public function updatePropertyTypeUsage(Request $request,$id): JsonResponse
    {
        $request->validate([
            'p_usage_type_id' => ['required', 'exists:p_usage_types,id']
        ]);
        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);

        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DPropertyService->changeTypeUsage($DProperty,$request->input('p_usage_type_id'));
        return response()->json([
            'message' => "Type d'usage a été modifié avec succée.",
        ], 200);
    }

    public function updatePropertyState(Request $request,$id): JsonResponse
    {
        $request->validate([
            'state' => ['required', 'exists:p_states,state']
        ]);
        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);

        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DPropertyService->changePropertyStates($DProperty,$request->input('state'));
        return response()->json([
            'message' => "Type d'usage a été modifié avec succée.",
        ], 200);
    }

    public function createPropertyDocuments(Request $request,$id)
    {
        $request->validate([
            "files.*" => 'required|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif'
        ]);

        $DProperty = $this->DPropertyService
        ->getDPropertyById((int)$id, $this->DPropertyModel);
    if (!$DProperty) {
        return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
    }
    $this->DPropertyService->addPropertyDocument($DProperty, $request->all()['files']);
    return response()->json([
        'message' => "Documents ont été ajoutés avec succée.",
    ], 200);
    }

    public function createPropertyImages(Request $request,$id)
    {
        $request->validate([
            "files.*" => 'required|mimetypes:image/jpeg,image/png,image/gif'
        ]);
        $DProperty = $this->DPropertyService
        ->getDPropertyById($id, $this->DPropertyModel);
    if (!$DProperty) {
        return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
    }
    $this->DPropertyService->addPropertyImages($DProperty, $request->all()['files']);
    return response()->json([
        'message' => "Images ont été ajoutés avec succée.",
    ], 200);
    }

    public function getPropertyImages($id)
    {
        $DProperty = $this->DPropertyService
        ->getDPropertyById($id, $this->DPropertyModel);
        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DPropertyService->PropertyImages($DProperty);
        return response()->json($blocs);
    }

    public function getPropertyDocuments($id)
    {
        $DProperty = $this->DPropertyService
        ->getDPropertyById($id, $this->DPropertyModel);
        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $blocs = $this->DPropertyService->PropertyDocuments($DProperty);
        return response()->json($blocs);
    }

    public function changePropertyState(Request $request,$id)
    {
        $request->validate([
            "state" => 'required|exists:p_states,state'
        ]);
        $DProperty = $this->DPropertyService
            ->getDPropertyById($id, $this->DPropertyModel);
        if (!$DProperty) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DPropertyService->changeState($DProperty,$request->input('state'));
        return response()->json(['message' => "Projet a été modifié avec succée."], 202);
    }

    public function getPropertiesForOffer(Request $request)
    {
        $properties = $this->DPropertyService->getPropertiesForOffer(json_decode($request['projects']),$this->DPropertyModel,$request['property_type']);
        return response()->json($properties);
    }
}
