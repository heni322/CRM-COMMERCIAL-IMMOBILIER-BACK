<?php

namespace App\Services\PBankListServices;

use App\Http\Resources\PBankListResources\PBankListCollection;
use App\Http\Resources\PBankListResources\PBankListResource;
use App\Models\PBankList;

class PBankListService
{
    public function getPBankLists(PBankList $PBankListModel, $request)
    {
        return
            getRecords(
            $PBankListModel,
            $request->all()
        );
    }
}
