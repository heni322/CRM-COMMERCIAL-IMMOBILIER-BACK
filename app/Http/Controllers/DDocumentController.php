<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDDocumentRequest;
use App\Http\Requests\UpdateDDocumentRequest;
use App\Http\Resources\DDocumentResources\DDocumentCollection;
use App\Http\Resources\DDocumentResources\DDocumentResource;
use App\Models\DDocument;
use App\Models\DProject;
use App\Services\DDocumentServices\DDocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DDocumentController extends Controller
{
    private DDocumentService $DDocumentService;
    private DDocument $DDocumentModel;
    const PROPERTY_NOT_FOUND_MESSAGE = "Document non trouvé.";

    public function __construct(DDocumentService $DDocumentService)
    {
        $this->DDocumentService = $DDocumentService;
        $this->DDocumentModel = new DDocument();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $documents =  $this->DDocumentService
            ->getDDocuments($this->DDocumentModel, $request);
        return response()->json(
            new DDocumentCollection($documents)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StoreDDocumentRequest $request): JsonResponse
    {
        $projet = DProject::find(1);
        $DDocument = $this->DDocumentService
            ->createDDocument($request->validated(), $projet);
        return response()->json([
            'message' => "Document a été créé avec succès.",
            'data' => new DDocumentResource($DDocument)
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
        $DDocument = $this->DDocumentService
            ->getDDocumentById($id, $this->DDocumentModel);

        if (!$DDocument) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        return response()->json(new DDocumentResource($DDocument));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateDDocumentRequest $request, int $id): JsonResponse
    {
        $DDocument = $this->DDocumentService
            ->getDDocumentById($id, $this->DDocumentModel);
        if (!$DDocument) {

            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DDocumentService->editDDocument($DDocument, $request->validated());

        return response()->json([
            'message' => "Document a été modifié avec succée.",
            'data' =>  new DDocumentResource($DDocument)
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

        $DDocument = $this->DDocumentService
            ->getDDocumentById($id, $this->DDocumentModel);
        if (!$DDocument) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }
        $this->DDocumentService->deleteDDocument($DDocument);
        return response()->json(['message' => "Document a été supprimé avec succée."], 202);
    }

    /**
     * Update the status of a document.
     *
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updateStatus(int $id, Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', DDocument::STATUSES),
        ]);

        $DDocument = $this->DDocumentService
            ->getDDocumentById($id, $this->DDocumentModel);

        if (!$DDocument) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        $DDocument->update(['status' => $request->status]);

        return response()->json([
            'message' => "Le statut du document a été mis à jour avec succès.",
            'data' => new DDocumentResource($DDocument->fresh())
        ], 200);
    }

    public function viewDocument(int $idFile)
    {
        $dFile = $this->DDocumentService
            ->getDDocumentById($idFile, $this->DDocumentModel);
        if (!$dFile) {
            return response()->json(['message' => self::PROPERTY_NOT_FOUND_MESSAGE], 404);
        }

        if (Storage::exists($dFile->path)) {
            ob_end_clean();
            return Storage::response($dFile->path, $dFile->name);
        } else {
            return view('exceptions.file_not_found', ['data' => 'Le document est introuvable.']);
        }
    }
}
