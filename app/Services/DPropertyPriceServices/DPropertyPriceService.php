<?php

namespace App\Services\DPropertyPriceServices;

use App\Http\Resources\DPropertyPriceResources\DPropertyPriceCollection;
use App\Http\Resources\DPropertyPriceResources\DPropertyPriceResource;
use App\Http\Resources\DPropertyResources\DPropertyResource;
use App\Models\DPropertyPrice;
use App\Services\DDocumentServices\DDocumentService;
use App\Services\DImageServices\DImageService;
use Exception;

class DPropertyPriceService
{

    public function createDPropertyPrice(array $data, DPropertyPrice $DPropertyPriceModel)
    {
        return $DPropertyPriceModel::create($data);

    }


    public function editDPropertyPrice(DPropertyPrice $DPropertyPrice, array $data)
    {
        return $DPropertyPrice->update($data);
    }


    public function deleteDPropertyPrice(DPropertyPrice $DPropertyPrice): void
    {
        $DPropertyPrice->delete();
    }


    public function getDPropertyPriceById(int $id, DPropertyPrice $DPropertyPriceModel)
    {
        return $DPropertyPriceModel::where('id', $id)->first();
    }

    public function getDPropertyPrices(DPropertyPrice $DPropertyPriceModel, $request)
    {
        return
            getRecords(
            $DPropertyPriceModel,
            $request->all()
        );
    }

    public function genaratePrices($listOfPrices,$idProperty)
    {
        try {
            foreach($listOfPrices as $listOfPrice)
            {
                $this->createDPropertyPrice($listOfPrice + ['d_property_id'=>$idProperty], new DPropertyPrice());
            }
            return true;
        } catch (\Throwable $th) {
            throw new Exception($th);
        }
    }


}
