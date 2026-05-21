<?php

namespace App\Services\PClientCategoryServices;

use App\Exceptions\ModelCreationException;
use App\Http\Resources\PClientCategoryResources\PClientCategoryCollection;
use App\Http\Resources\PClientCategoryResources\PClientCategoryResource;
use App\Models\DProperty;
use App\Models\DPropertyPrice;
use App\Models\PClientCategory;
use App\Services\DPropertyPriceServices\DPropertyPriceService;
use Illuminate\Support\Facades\DB;

class PClientCategoryService
{

    public function createPClientCategory(array $data, PClientCategory $PClientCategoryModel)
    {


        try {
            DB::beginTransaction();
            $clientCategory = $PClientCategoryModel::create($data);

            $properties = DPropertyPrice::select('d_property_id')->distinct()->get();

            foreach ($properties as $property) {
                $price = DPropertyPrice::where('d_property_id', $property->d_property_id)->first();
                if ($price) {
                    $data = [
                        "p_client_category_id" => $clientCategory->id,
                        "selling_price" => $price->selling_price,
                        "various_price" => $price->various_price,
                        "d_property_id" => $price->d_property_id,
                    ];
                    (new DPropertyPriceService)->createDPropertyPrice($data, new DPropertyPrice());
                }
            }
            DB::commit();
            return $clientCategory     ;
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            throw new ModelCreationException("Une erreur inattendue s'est produite.");
        }
    }


    public function editPClientCategory(PClientCategory $PClientCategory, array $data)
    {
        return $PClientCategory->update($data);
    }


    public function deletePClientCategory(PClientCategory $PClientCategory): void
    {
        $PClientCategory->delete();
    }


    public function getPClientCategoryById(int $id, PClientCategory $PClientCategoryModel)
    {
        return $PClientCategoryModel::where('id', $id)->first();
    }

    public function getPClientCategorys(PClientCategory $PClientCategoryModel, $request)
    {
        return
            getRecords(
            $PClientCategoryModel,
            $request->all()
                );
    }
}
