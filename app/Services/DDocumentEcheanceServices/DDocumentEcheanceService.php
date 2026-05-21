<?php

namespace App\Services\DDocumentEcheanceServices;

use App\Exceptions\ModelCreationException;
use App\Models\DDocumentEcheance;
use App\Models\DDocumentHeader;
use App\Models\PPreference;
use Illuminate\Support\Facades\DB;

class DDocumentEcheanceService
{

    public function createDDocumentEcheance(array $data, DDocumentEcheance $DDocumentEcheanceModel,$id)
    {
        $totalPercentage = array_sum(array_column($data['payment_lines'], 'percentage'));
        if ($totalPercentage != 100) {
            throw new \Exception('La somme des pourcentages doit être égale à 100.');
        }
        foreach($data['payment_lines'] as $data)
        {
            $amount = $this->amountEcheance($id,$data['percentage']);
            $DDocumentEcheanceModel::create($data + ['d_document_header_id' => $id , 'amount' => $amount]);
        }
        return true;
    }

    public function amountEcheance($id,$percentage)
    {
        $document = DDocumentHeader::find($id);
        return round($document->amount_total * ($percentage / 100),PPreference::first()->pluck('round')[0]);
    }


    public function editDDocumentEcheance(DDocumentEcheance $DDocumentEcheance, array $data)
    {
        return $DDocumentEcheance->update($data);
    }


    public function deleteDDocumentEcheance(DDocumentEcheance $DDocumentEcheance): void
    {
        $DDocumentEcheance->delete();
    }


    public function getDDocumentEcheanceById(int $id, DDocumentEcheance $DDocumentEcheanceModel)
    {
        return $DDocumentEcheanceModel::where('id', $id)->first();
    }

    public function getDDocumentEcheances(DDocumentEcheance $DDocumentEcheanceModel, $request)
    {
        return
            getRecords(
            $DDocumentEcheanceModel,
            $request->all()
        );
    }
    public function echeanceDocuments($id)
    {
        return DDocumentEcheance::where('d_document_header_id',$id)->get();
    }

    public function updateEcheances(array $data, DDocumentEcheance $DDocumentEcheanceModel,$id)
    {
        try {
            DB::beginTransaction();
            $DDocumentEcheanceModel::where('d_document_header_id',$id)->delete();
            $this->createDDocumentEcheance($data,$DDocumentEcheanceModel,$id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ModelCreationException($e->getMessage());
        }
    }
}
