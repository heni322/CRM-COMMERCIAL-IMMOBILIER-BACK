<?php

namespace App\Services\DStatsServices;

use App\Models\DDocumentHeader;
use App\Models\DProperty;
use App\Models\PNature;
use App\Models\PPreference;
use App\Models\PPropertyType;
use App\Services\DDocumentHeaderServices\DDocumentHeaderService;
use Carbon\Carbon;
use Exception;

class DStatsService
{
    private DProperty $DPropertyModel;
    private DDocumentHeader $DDocumentHeaderModel;
    public function __construct()
    {
        $this->DPropertyModel = new DProperty();
        $this->DDocumentHeaderModel = new DDocumentHeader();
    }

    public function getDocuemnts()
    {
        return (new DDocumentHeaderService())->getDDocumentHeaders($this->DDocumentHeaderModel, []);
    }

    public function propertyStates()
    {
        $properties = $this->DPropertyModel::all();
        $propertiesDispo = $this->DPropertyModel::where('state', 4)->get();
        $propertiesNoDispo = $this->DPropertyModel::where('state', 5)->get();
        $propertiesSold = $this->DPropertyModel::where('state', 6)->get();
         $PropertyArray = [
            "total_properties" => $properties->count(),
            "properties_dispo" => [
                "value" => $propertiesDispo->count(),
                "percentage" => ($properties->count()) ? round(($propertiesDispo->count() / $properties->count()) * 100,2) : 0,
            ],
            "properties_no_dispo" => [
                "value" => $propertiesNoDispo->count(),
                "percentage" => ($properties->count()) ? round(($propertiesNoDispo->count() / $properties->count()) * 100,2) : 0,
            ],
            "properties_sold" => [
                "value" => $propertiesSold->count(),
                "percentage" => ($properties->count()) ? round(($propertiesSold->count() / $properties->count()) * 100,2) : 0,
            ]
        ];
        return  $PropertyArray;
    }

    public function getDocumentCurrentYear($request)
    {
        $currentYear = now()->year;
        $documentService = new DDocumentHeaderService();
        $allDocumentsQuery = $documentService->getDDocumentHeaders($this->DDocumentHeaderModel, $request);
        return $allDocumentsQuery->filter(function ($document) use ($currentYear) {
            return $document->created_at->year === $currentYear;
        });
    }

    public function documentValidationStates($request)
    {
        $documents = $this->getDocumentCurrentYear($request);
        $documentOffre = $documents->where('nature', 0);
        $documentLettre = $documents->where('nature', 1);
        $documentPromesse = $documents->where('nature', 2);
        $documentContract = $documents->where('nature', 3);

        $documentOffreValidate = $documentOffre->where('state', 8);
        $documentLettreValidate = $documentLettre->where('state', 8);
        $documentPromesseValidate = $documentPromesse->where('state', 8);
        $documentContractValidate = $documentContract->where('state', 8);

        $documentArray = [
            "total_documents" => $documents->count(),
            "offre_document" => [
                "total" => $documentOffre->count(),
                "validate" => $documentOffreValidate->count(),
                "percentage" => $documentOffre->count() ? round(($documentOffreValidate->count() / $documentOffre->count()) * 100, 2) : 0,
            ],
            "lettre_document" => [
                "total" => $documentLettre->count(),
                "validate" => $documentLettreValidate->count(),
                "percentage" => $documentLettre->count() ? round(($documentLettreValidate->count() / $documentLettre->count()) * 100, 2) : 0,
            ],
            "promesse_document" => [
                "total" => $documentPromesse->count(),
                "validate" => $documentPromesseValidate->count(),
                "percentage" => $documentPromesse->count() ? round(($documentPromesseValidate->count() / $documentPromesse->count()) * 100, 2) : 0,
            ],
            "contract_document" => [
                "total" => $documentContract->count(),
                "validate" => $documentContractValidate->count(),
                "percentage" => $documentContract->count() ? round(($documentContractValidate->count() / $documentContract->count()) * 100, 2) : 0,
            ]
        ];

        return $documentArray;
    }
        public function getDocumentAmountMonthly($request)
    {
        $documentService = new DDocumentHeaderService();
        $allDocument = $documentService->getDDocumentHeaders($this->DDocumentHeaderModel, $request);
        $currentYear = Carbon::now()->year;
        $documentsByNatureAndMonth = [];
        $allDocument->each(function ($document) use (&$documentsByNatureAndMonth, $currentYear) {
            $nature = $document->nature;
            if (!isset($documentsByNatureAndMonth[$nature]) ) {
                $documentsByNatureAndMonth[$nature] = collect();
            }
            if ($document->created_at->year === $currentYear) {
                $month = $document->created_at->format('m');
                if (!isset($documentsByNatureAndMonth[$nature][$month])) {
                    $documentsByNatureAndMonth[$nature][$month] = 0;
                }
                $documentsByNatureAndMonth[$nature][$month] += $document->amount_total;
            }
        });

        $result = [];
        foreach ($documentsByNatureAndMonth as $nature => $monthlySums) {
            $amountsCurrentYear = [];
            for ($month = 1; $month <= 12; $month++) {
                $formattedMonth = str_pad($month, 2, '0', STR_PAD_LEFT);
                $amountsCurrentYear[] = $monthlySums[$formattedMonth] ?? 0;
            }
            $result [] = [
                "name" => PNature::where('nature',$nature)->value('entitled'),
                "data" =>$amountsCurrentYear
            ];
        }

        return $result;
    }

    public function propertyDispoPerType()
    {
        $propertiesDispo = $this->DPropertyModel::where('state', 4)->get();
        $propertyTypes = $this->DPropertyModel::distinct('p_property_type_id')->pluck('p_property_type_id');
        foreach ($propertyTypes as $propertyType) {
            $typeProperties = $this->DPropertyModel::where('p_property_type_id', $propertyType)->get();
            $names[] = PPropertyType::where('id',$propertyType)->value('entitled');
            $value[] = ($propertiesDispo->count()) ? round(($typeProperties->where('state', 4)->count()/$propertiesDispo->count()) * 100,2) : 0;
        }
        return [
            "names" => $names,
            "values" => $value
        ];
    }

    public function offreToStats($request)
    {
        $documents = $this->getDocumentCurrentYear($request);
        $offreDocuments = $documents->where('nature',0);
        $values =  [
            ($offreDocuments->count())?round(($offreDocuments->where('state',8)->count()/$offreDocuments->count()) * 100,2) : 0,
            ($offreDocuments->count())?round(($offreDocuments->where('state',8)->where('transferred',1)->count()/$offreDocuments->count()) * 100,2) : 0,
        ];
        return [
            "names" => ['validation','affaire_conclu'],
            "values" => $values
        ];

    }

    public function soldProperties()
    {
        $properties = $this->DPropertyModel::where('state', 6)
            ->with(['project', 'bloc', 'propertyType'])
            ->get();

        return $properties->map(function ($property) {
            return [
                'id'           => $property->id,
                'reference'    => $property->reference,
                'entitled'     => $property->entitled,
                'project'      => $property->project?->entitled,
                'bloc'         => $property->bloc?->entitled,
                'type'         => $property->propertyType?->entitled,
                'surface'      => $property->surface,
                'selling_price'=> $property->selling_price,
                'floor'        => $property->floor,
            ];
        });
    }

}
