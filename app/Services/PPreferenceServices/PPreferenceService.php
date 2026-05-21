<?php

namespace App\Services\PPreferenceServices;

use App\Models\PPreference;
use Illuminate\Database\Eloquent\Collection;

class PPreferenceService
{

    public function createPreference(array $data, PPreference $preferenceModel): PPreference
    {
        return $preferenceModel::create($data);
    }

    public function editPreference(PPreference $preference, array $data): void
    {
        $preference->update($data);
    }

    public function deletePreference(PPreference $preference): void
    {
        $preference->delete();
    }

    public function getPreferenceById(int $id, PPreference $preferenceModel)
    {
        return $preferenceModel::where('id', $id)->first();
    }

    public function getPreferences(PPreference $preferenceModel, $request)
    {
        return getRecords($preferenceModel, $request->all())[0];
    }
}
