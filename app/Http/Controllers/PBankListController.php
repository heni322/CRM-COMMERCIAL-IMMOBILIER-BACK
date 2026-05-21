<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePBankListRequest;
use App\Http\Requests\UpdatePBankListRequest;
use App\Http\Resources\PBankListResources\PBankListCollection;
use App\Http\Resources\PBankListResources\PBankListResource;
use App\Models\PBankList;
use App\Services\PBankListServices\PBankListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PBankListController extends Controller
{
    private PBankListService $PBankListService;
    private PBankList $PBankListModel;

    public function __construct(PBankListService $PBankListService)
    {
        $this->PBankListService = $PBankListService;
        $this->PBankListModel = new PBankList();
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $banks = $this->PBankListService
            ->getPBankLists($this->PBankListModel, $request);
                        return response()->json(
                $banks
                );
    }
}
