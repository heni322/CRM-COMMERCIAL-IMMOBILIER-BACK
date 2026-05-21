<?php

namespace App\Services\DHistoryServices;

use App\Models\DPropertyHistoty;

class DPropertyHistoryService
{
    public function addHistory(array $data, DPropertyHistoty $dPropertyHistory)
    {
        return $dPropertyHistory::create($data);
    }
}
