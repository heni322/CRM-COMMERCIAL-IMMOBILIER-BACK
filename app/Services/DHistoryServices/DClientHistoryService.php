<?php

namespace App\Services\DHistoryServices;

use App\Models\DClientHistory;

class DClientHistoryService
{
    public function addHistory(array $data, DClientHistory $dClientHistory)
    {
        return $dClientHistory::create($data);
    }
}
