<?php

namespace App\Services\DHistoryServices;

use App\Models\DProjectHistory;

class DProjectHistoryService
{
    public function addHistory(array $data, DProjectHistory $dProjectHistory)
    {
        return $dProjectHistory::create($data);
    }
}
