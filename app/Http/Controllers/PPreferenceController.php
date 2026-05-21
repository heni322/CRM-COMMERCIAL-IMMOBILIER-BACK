<?php

namespace App\Http\Controllers;

use App\Models\PPreference;
use App\Http\Requests\StorePPreferenceRequest;
use App\Http\Requests\UpdatePPreferenceRequest;
use App\Services\PPreferenceServices\PPreferenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PPreferenceController extends Controller
{
    private PPreferenceService $pPreferenceService;
    private PPreference $pPreferenceModel;
    const PREFERENCE_NOT_FOUND_MESSAGE = "Preference non trouvé.";

    public function __construct(PPreferenceService $pPreferenceService)
    {
        $this->pPreferenceService = $pPreferenceService;
        $this->pPreferenceModel = new PPreference();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', $this->pPreferenceModel);

        return response()->json($this->pPreferenceService
            ->getPreferences($this->pPreferenceModel, $request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return JsonResponse
     */
    public function store(StorePPreferenceRequest $request): JsonResponse
    {
        $pPreference = $this->pPreferenceService
            ->createPreference($request->validated(), $this->pPreferenceModel);

        return response()->json([
            'message' => "Preference a été créé avec succès.",
            'data' => $pPreference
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
        $pPreference = $this->pPreferenceService
            ->getPreferenceById($id, $this->pPreferenceModel);

        if (!$pPreference) {
            return response()->json(['message' => self::PREFERENCE_NOT_FOUND_MESSAGE], 404);
        }

        $this->authorize('view', $pPreference);

        return response()->json($pPreference);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePPreferenceRequest $request, int $id = 1): JsonResponse
    {
        $pPreference = $this->pPreferenceService
            ->getPreferenceById($id, $this->pPreferenceModel);

        if (!$pPreference) {

            return response()->json(['message' => self::PREFERENCE_NOT_FOUND_MESSAGE], 404);
        }

        $this->pPreferenceService->editPreference($pPreference, $request->validated());

        return response()->json([
            'message' => "Preference a été modifié avec succée.",
            'data' =>  $pPreference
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

        $pPreference = $this->pPreferenceService
            ->getPreferenceById($id, $this->pPreferenceModel);

        if (!$pPreference) {

            return response()->json(['message' => self::PREFERENCE_NOT_FOUND_MESSAGE], 404);
        }
        $this->authorize('delete', $pPreference);

        $this->pPreferenceService->deletePreference($pPreference);

        return response()->json(['message' => "Preference a été supprimé avec succée."], 202);
    }
}
