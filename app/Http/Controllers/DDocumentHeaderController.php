<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDDocumentHeaderRequest;
use App\Http\Requests\StoreDOpointmentRequest;
use App\Http\Requests\UpdateDDocumentHeaderRequest;
use App\Http\Resources\DDocumentHeaderResources\DDocumentHeaderCollection;
use App\Http\Resources\DDocumentHeaderResources\DDocumentHeaderResource;
use App\Models\DDocumentEcheance;
use App\Models\DDocumentHeader;
use App\Models\DDocumentLine;
use App\Models\DProperty;
use App\Services\DDocumentHeaderServices\DDocumentHeaderService;
use App\Services\DPropertyServices\DPropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DDocumentHeaderController extends Controller
{
    private DDocumentHeaderService $DDocumentHeaderService;
    private DDocumentHeader $DDocumentHeaderModel;
    private DDocumentLine $DDocumentLineModel;

    const PROPERTY_NOT_FOUND_MESSAGE = "Document non trouvé.";

    public function __construct(DDocumentHeaderService $DDocumentHeaderService)
    {
        $this->DDocumentHeaderService = $DDocumentHeaderService;
        $this->DDocumentHeaderModel = new DDocumentHeader();
        $this->DDocumentLineModel = new DDocumentLine();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $documents =  $this->DDocumentHeaderService
            ->getDDocumentHeaders($this->DDocumentHeaderModel, $request);
        return response()->json(
            new DDocumentHeaderCollection($documents)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDDocumentHeaderRequest $request): JsonResponse
    {
        $DDocumentHeader = $this->DDocumentHeaderService
            ->createDDocumentHeader($request->validated(), $this->DDocumentHeaderModel);
        return response()->json([
            'message' => "Document a été créé avec succès.",
            'data' => new DDocumentHeaderResource($DDocumentHeader)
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
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        return response()->json(new DDocumentHeaderResource($DDocumentHeader));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDDocumentHeaderRequest $request, int $id): JsonResponse
    {
        // dd($request->all());
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        if ($DDocumentHeader->state == 8) {
            return response()->json(['message' => 'Vous ne pouvez pas modifier ce document'], 404);
        }
        $this->DDocumentHeaderService->editDDocumentHeader($DDocumentHeader, $request->validated(), $this->DDocumentLineModel);
        return response()->json([
            'message' => "Document a été modifié avec succée.",
            'data' =>  new DDocumentHeaderResource($DDocumentHeader)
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
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        if ($DDocumentHeader->state == 8) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer ce document'], 404);
        }
        $this->DDocumentHeaderService->deleteDDocumentHeader($DDocumentHeader);
        return response()->json(['message' => "Document a été supprimé avec succée."], 202);
    }

    public function changeDocumentNature(Request $request, $id)
    {
        $request->validate([
            "nature" => 'required|exists:p_natures,nature'
        ]);
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        if ($DDocumentHeader->nature == 3) {
            return response()->json(['message' => 'Vous ne pouvez pas changer l\'étape de document'], 404);
        }
        if ($DDocumentHeader->state != 8) {
            return response()->json(['message' => 'Ce document n\'est pas encore validé'], 404);
        }
        if ($DDocumentHeader->transferred) {
            return response()->json(['message' => 'Ce document est déja transformé'], 404);
        }
        $DDocumentHeader = $this->DDocumentHeaderService->changeNature($DDocumentHeader, $request->input('nature'));
        return response()->json([
            'message' => "Document a été modifié avec succée.",
            'data' =>  new DDocumentHeaderResource($DDocumentHeader)
        ], 200);
    }
    public function changeDocumentState(Request $request, $id)
    {
        $request->validate([
            "state" => 'required|exists:p_states,state'
        ]);
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        if ($DDocumentHeader->state !== 7) {
            return response()->json(['message' => 'Vous ne pouvez pas changer le status de document'], 404);
        }
        $echeances = DDocumentEcheance::where('d_document_header_id', $DDocumentHeader->id)->get();
        if (in_array($DDocumentHeader->nature, [1, 2, 3]) && !count($echeances)) {
            return response()->json(['message' => 'Ajoutez des écheances pour valider !'], 404);
        }
        $this->DDocumentHeaderService->changeState($DDocumentHeader, $request->input('state'));
        return response()->json(['message' => "Document a été modifié avec succée."], 202);
    }
    public function generateDocument(int $id)
    {
        $document = $this->DDocumentHeaderService->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$document) {
            return response()->json(['message' => 'Pas de document'], 404);
        }
        $path = $this->DDocumentHeaderService->getPathOfAnyFileForContract($document) . '/' . $document->reference . '.pdf';
        $response = getPdf(
            $path,
            'inline',
            $document->reference
        );
        if (!$response) {
            return view('exceptions.file_not_found', ['data' => 'Le pdf du contrat est introuvable.']);
        }
        return $response;
    }

    public function calculDocumentHeader(Request $request)
    {
        return $this->DDocumentHeaderService->calculeDocumentHeader($request->all());
    }

    public function CreateDocumentAppointment(Request $request, $id)
    {
        $validatedData = $request->validate([
            'entitled' => 'required|string',
            'description' => 'nullable|string',
            'p_appointment_type_id' => 'required|exists:p_appointment_types,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'state' => 'required|integer',
        ]);
        $document = $this->DDocumentHeaderService->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$document) {
            return response()->json(['message' => 'Pas de document'], 404);
        }
        return $this->DDocumentHeaderService->createAppointment($document, $validatedData);
    }
    public function getDocumentAppointments($id)
    {
        $DDocuemnt = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocuemnt) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        return $this->DDocumentHeaderService->documentAppointments($id);
    }

    public function getPropertyDocument($id, Request $request)
    {
        $proeprty = (new DPropertyService())->getDPropertyById($id, new DProperty);
        if (!$proeprty) {
            return response()->json(['message' => "Bien non trouvé."], 404);
        }
        return new DDocumentHeaderCollection($this->DDocumentHeaderService->propertyDocument($id, $request));
    }

    public function addDocuments($id, Request $request)
    {
        $validatedData = $request->validate([
            "files.*" => 'required|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif',
        ]);
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DDocumentHeaderService->addDocuments($validatedData, $DDocumentHeader);
        return response()->json(['message' => 'Documents ont été ajoutés avec succès'], 404);
    }
    public function getDocumentFiles($id)
    {
        $DDocumentHeader = $this->DDocumentHeaderService
            ->getDDocumentHeaderById($id, $this->DDocumentHeaderModel);
        if (!$DDocumentHeader) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $files = $this->DDocumentHeaderService->documentFiles($DDocumentHeader);
        return response()->json($files);
    }
}
