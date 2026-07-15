<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDDocumentEcheanceRequest;
use App\Http\Requests\UpdateDDocumentEcheanceRequest;
use App\Http\Resources\DDocumentEcheanceResources\DDocumentEcheanceCollection;
use App\Http\Resources\DDocumentEcheanceResources\DDocumentEcheanceResource;
use App\Models\DDocumentEcheance;
use App\Models\DDocumentHeader;
use App\Services\DDocumentEcheanceServices\DDocumentEcheanceService;
use App\Services\DDocumentHeaderServices\DDocumentHeaderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DDocumentEcheanceController extends Controller
{
    private DDocumentEcheanceService $DDocumentEcheanceService;
    private DDocumentEcheance $DDocumentEcheanceModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Echéance non trouvé.";

    public function __construct(DDocumentEcheanceService $DDocumentEcheanceService)
    {
        $this->DDocumentEcheanceService = $DDocumentEcheanceService;
        $this->DDocumentEcheanceModel = new DDocumentEcheance();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $usageTypes = $this->DDocumentEcheanceService
            ->getDDocumentEcheances($this->DDocumentEcheanceModel, $request);
            return response()->json(
                new DDocumentEcheanceCollection($usageTypes)
                );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDDocumentEcheanceRequest $request,$id): JsonResponse
    {
        $DDocumentHeader = (new DDocumentHeaderService())
        ->getDDocumentHeaderById($id, new DDocumentHeader());
        if (!$DDocumentHeader) {
            return response()->json(['message' => "Document non trouvé."], 404);
        }
        // if($DDocumentHeader->nature == 0)
        // {
        //     return response()->json(['message' => "C'est une offre !"], 404);
        // }
        $echeances = $this->DDocumentEcheanceModel::where('d_document_header_id',$id)->get();
        if (count($echeances))
        {
            return response()->json(['message' => "Échéances de ce document ont déjà rempli."], 404);
        }
        $this->DDocumentEcheanceService
            ->createDDocumentEcheance($request->validated(), $this->DDocumentEcheanceModel,$id);
        return response()->json([
            'message' => "Echeances ont été créé avec succès.",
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
        $DDocumentEcheance = $this->DDocumentEcheanceService
            ->getDDocumentEcheanceById($id, $this->DDocumentEcheanceModel);

        if (!$DDocumentEcheance) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DDocumentEcheanceResource($DDocumentEcheance));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDDocumentEcheanceRequest $request, int $id): JsonResponse
    {
        $DDocumentEcheance = $this->DDocumentEcheanceService
            ->getDDocumentEcheanceById($id, $this->DDocumentEcheanceModel);
        if (!$DDocumentEcheance) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DDocumentEcheanceService->editDDocumentEcheance($DDocumentEcheance, $request->validated());

        return response()->json([
            'message' => "Type de usage a été modifié avec succée.",
            'data' =>  new DDocumentEcheanceResource($DDocumentEcheance)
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

        $DDocumentEcheance = $this->DDocumentEcheanceService
            ->getDDocumentEcheanceById($id, $this->DDocumentEcheanceModel);

        if (!$DDocumentEcheance) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $this->DDocumentEcheanceService->deleteDDocumentEcheance($DDocumentEcheance);

        return response()->json(['message' => "Type de usage a été supprimé avec succée."], 202);
    }

    public function getEcheanceDocument($id)
    {
        $DDocumentHeader = (new DDocumentHeaderService())
        ->getDDocumentHeaderById($id, new DDocumentHeader());
        if (!$DDocumentHeader) {
            return response()->json(['message' => "Document non trouvé."], 404);
        }
        $echeances = $this->DDocumentEcheanceService
        ->echeanceDocuments($id);
        return response()->json($echeances);
    }

    public function updateDocumentEcheances(StoreDDocumentEcheanceRequest $request, int $id): JsonResponse
    {
        $DDocumentHeader = (new DDocumentHeaderService())
        ->getDDocumentHeaderById($id, new DDocumentHeader());
        if (!$DDocumentHeader) {
            return response()->json(['message' => "Document non trouvé."], 404);
        }
        $this->DDocumentEcheanceService
            ->updateEcheances($request->validated(), $this->DDocumentEcheanceModel,$id);
        return response()->json([
            'message' => "Echeances ont été modifiés avec succès.",
        ], 201);
    }


}
