<?php

namespace App\Services\DPropertyServices;

use App\Models\DProject;
use App\Models\DProperty;
use App\Models\PFee;
use App\Models\PPreference;
use App\Services\DDocumentServices\DDocumentService;
use App\Services\DImageServices\DImageService;

class DPropertyService
{

    public function createDProperty(array $data, DProperty $DPropertyModel)
    {
        $property =  $DPropertyModel::create($data + ['state' => 4]);
        if(isset($data['files']))
        {
            $this->addPropertyDocument($property,$data['files']);
        }
        return $property;
    }


    public function editDProperty(DProperty $DProperty, array $data)
    {
        return $DProperty->update($data);
    }


    public function deleteDProperty(DProperty $DProperty): void
    {
        $DProperty->delete();
    }


    public function getDPropertyById(int $id, DProperty $DPropertyModel)
    {
        return $DPropertyModel::where('id', $id)->first();
    }

    public function getDPropertys(DProperty $DPropertyModel, $request)
    {
        return
            getRecords(
            $DPropertyModel,
            $request->all(),
            // 'state' renamed to 'stateInfo' on the model to avoid the column/relation
            // name collision that caused Eloquent to overwrite the raw integer value.
            ['prices','propertyType','usageType','stateInfo','project']
        );
    }

    public function changeTypeUsage($property,$typeUsage)
    {
        $property->update([
            'p_usage_type_id' => $typeUsage
        ]);
        return true;
    }

    public function changePropertyStates($property,$state)
    {
        $property->update([
            'state' => $state
        ]);
        return true;
    }

    public function addPropertyDocument($project,$files)
    {
        foreach($files as $file)
        {
            (new DDocumentService())->createDDocument($file,$project);
        }
    }

    public function addPropertyImages($project,$files)
    {
        foreach($files as $file)
        {
            (new DImageService())->createDImage($file,$project);
        }
    }

    public function propertyImages(DProperty $DPropertyModel)
    {
        return $DPropertyModel->images;
    }

    public function propertyDocuments(DProperty $DPropertyModel)
    {
        return $DPropertyModel->documents;
    }

    public function changeState($property,$state)
    {
        $property->update([
            'state' => $state
        ]);
        return true;
    }

    public function getPropertiesForOffer($listOfProjects, DProperty $DPropertyModel, $propertyType = null)
    {
        // Cache preferences once
        $preference = PPreference::first();
        $roundPrecision = $preference->pluck('round')[0];
        $tvaRate = $preference->pluck('tva')[0];

        // Helper: evaluate a condition like ">= 500000"
        $evaluateCondition = function (float $price, string $condition): bool {
            if (preg_match('/^(>=|<=|>|<|==|!=)\s*([\d.]+)$/', trim($condition), $m)) {
                $threshold = (float) $m[2];
                return match ($m[1]) {
                    '>='    => $price >= $threshold,
                    '<='    => $price <= $threshold,
                    '>'     => $price > $threshold,
                    '<'     => $price < $threshold,
                    '=='    => $price == $threshold,
                    '!='    => $price != $threshold,
                    default => false,
                };
            }
            return false;
        };

        // Helper: evaluate an expression like "* 0.025" or "+ 500"
        $calculateFee = function (float $price, string $expression): float {
            if (preg_match('/^([+\-*\/])\s*([\d.]+)$/', trim($expression), $m)) {
                $operand = (float) $m[2];
                return match ($m[1]) {
                    '*'     => $price * $operand,
                    '/'     => $operand != 0 ? $price / $operand : 0,
                    '+'     => $price + $operand,
                    '-'     => $price - $operand,
                    default => 0,
                };
            }
            return 0;
        };

        $fees = PFee::all();
        $properties = [];

        if (empty($listOfProjects)) {
            return [];
        }

        foreach ((array) $listOfProjects as $listOfProject) {
            $query = $DPropertyModel::with('propertyType')
                ->where('d_project_id', $listOfProject)
                ->where('state', 4);

            if ($propertyType) {
                $query->where('p_property_type_id', $propertyType);
            }

            $propertys = $query->get()->toArray();
            $project = DProject::find($listOfProject);

            foreach ($propertys as &$property) {
                $property['property_type']       = $property['property_type']['entitled'];
                $sellingPrice                    = (float) $property['selling_price'];
                $priceTTC                        = round($sellingPrice + ($sellingPrice * $tvaRate / 100), 2);

                $property['price_unitaire_HT']   = round($sellingPrice, $roundPrecision);
                $property['d_property_id']       = $property['id'];
                $property['reference_property']  = $property['reference'];
                $property['entitled_property']   = $property['entitled'];
                $property['price_unitaire_HTNet'] = 0;
                $property['price_unitaire_TTC']  = $priceTTC;
                $property['tva']                 = $tvaRate;
                $property['discount']            = 0;
                $property['amount_TVA']          = 0;

                foreach ($fees as $fee) {
                    if ($evaluateCondition($priceTTC, $fee['condition'])) {
                        $cpfValue = $calculateFee($priceTTC, $fee->cpf);

                        $property['registration_fees'] = str_contains($fee['registration_fees'], '*')
                            ? $cpfValue
                            : intval($fee['registration_fees']);

                        $property['registration_fees_compl'] = str_contains($fee['registration_fees_compl'], '*')
                            ? $cpfValue
                            : intval($fee['registration_fees_compl']);

                        $property['cpf'] = $cpfValue;
                        break;
                    }
                }

                $property['lotiss_fees']   = $project->lotiss_fees  ?? 0;
                $property['trustee_fees']  = $project->trustee_fees ?? 0;
                $property['lawyer_fees']   = $project->lawyer_fees  ?? 0;
                $property['folder_fees']   = $project->folder_fees  ?? 0;
                $property['others_fees']   = $project->others_fees  ?? 0;
                $property['project_name']  = $project->entitled;
            }

            $properties[] = $propertys;
        }

        return array_merge(...$properties);
    }

     public function addPrices($propertys,$listOfProject)
     {
        foreach($propertys as &$property)
        {
            $project = DProject::find($listOfProject);
            $property['price_unitaire_HT'] = $property['selling_price'];
            $priceTTC = $property['price_unitaire_TTC'];
            $fees = PFee::all();
            foreach($fees as $fee)
            {
                $condition = $fee['condition'];
                eval("\$test = $priceTTC $condition;");
                if($test)
                {
                    $property['registration_fees'] = (str_contains($fee['registration_fees'],'*'))? eval("\$price = $priceTTC $fee->cpf;")  :$fee['registration_fees'];
                    $property['registration_fees_compl'] = (str_contains($fee['registration_fees'],'*'))? eval("\$price = $priceTTC $fee->cpf;") :intval($fee['registration_fees_compl']);
                    eval("\$price = $priceTTC $fee->cpf;");
                    $property['cpf'] = $price;
                    break;
                }
            }
            $property['lotiss_fees'] = $project->lotiss_fees;
            $property['trustee_fees'] = $project->trustee_fees;
            $property['lawyer_fees'] = $project->lawyer_fees;
            $property['folder_fees'] = $project->folder_fees;
            $property['others_fees'] = $project->others_fees;
        }
        return $propertys;
     }
}
