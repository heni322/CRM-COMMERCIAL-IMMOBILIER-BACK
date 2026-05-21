<?php

namespace App\Http\Controllers;

use App\Services\DStatsServices\DStatsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    private DStatsService $DStateService;

    public function __construct(DStatsService $DStateService)
    {
        $this->DStateService = $DStateService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function propertyStats(): JsonResponse
    {
        return response()->json(
            $this->DStateService->propertyStates()
            );
    }
    public function propertyTypeStats(): JsonResponse
    {
        return response()->json(
            $this->DStateService->propertyDispoPerType()
            );
    }

    public function documentStats(Request $request): JsonResponse
    {
        return response()->json(
            $this->DStateService->documentValidationStates($request)
            );
    }

    public function documentAmountMonthly(Request $request): JsonResponse
    {
        return response()->json(
            $this->DStateService->getDocumentAmountMonthly($request)
            );
    }
    public function offreToStats(Request $request): JsonResponse
    {
        return response()->json(
            $this->DStateService->offreToStats($request)
            );
    }

    public function soldProperties(): JsonResponse
    {
        return response()->json(
            $this->DStateService->soldProperties()
        );
    }

}
