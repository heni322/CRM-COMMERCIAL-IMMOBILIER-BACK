<?php

namespace App\Services\DDocumentHeaderServices;

use App\Exceptions\ModelCreationException;
use App\Models\DClient;
use App\Models\DClientHistory;
use App\Models\DDocumentEcheance;
use App\Models\DDocumentHeader;
use App\Models\DDocumentLine;
use App\Models\DOpointment;
use App\Models\DProject;
use App\Models\DProperty;
use App\Models\DPropertyHistoty;
use App\Models\PClientType;
use App\Models\PFee;
use App\Models\PNature;
use App\Models\PPreference;
use App\Models\PPropertyType;
use App\Services\DDocumentEcheanceServices\DDocumentEcheanceService;
use App\Services\DDocumentServices\DDocumentService;
use App\Services\DHistoryServices\DClientHistoryService;
use App\Services\DHistoryServices\DPropertyHistoryService;
use App\Services\DOpointmentServices\DOpointmentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use DOMDocument;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Rmunate\Utilities\SpellNumber;

class DDocumentHeaderService
{
    public function createDDocumentHeader(array $data, DDocumentHeader $DDocumentHeaderModel)
    {
        $errorMsg = '';
        $documentEntete = null;
        DB::transaction(function () use (
            $data,
            $DDocumentHeaderModel,
            &$errorMsg,
            &$documentEntete,
        ) {
            try {
                $reference = $this->getReference($data);
                $data['step'] = $this->addStep($data);
                $documentEntete = $DDocumentHeaderModel->create($data + ['state' => 7, 'reference' => $reference, 'creator_id' => (isset($data['commercial_id']))? $data['commercial_id']: auth()->user()->id]);
                $clientHistory = [
                    'entitled' => 'Offre créé',
                    'description' => auth()->user()->name . ' a créé un offre pour le client ' . $documentEntete->client->name,
                    'color' => 'text-blue-500',
                    'date' => dateNow(),
                    'creator' => auth()->user()->name,
                    'd_client_id' => $documentEntete->client->id,
                    'icon' => 'mdi-history'
                ];
                (new DClientHistoryService)->addHistory($clientHistory, new DClientHistory());
                // $this->createLinesDocuement($data, $DDocumentLineModel, $DDocumentHeaderModel, $documentEntete);
            } catch (\Exception $e) {
                $errorMsg = 'There was an error during the transaction rollback.';
                throw $e;
            }
        });
        return $documentEntete;
    }
    public function addStep($data)
    {
        if(isset($data['type_transformed']))
        {
            return 2;
        }
        return 1;
    }
    public function getReference($data)
    {
            $reference = null;
            switch ($data['nature']) {
            case 0 :
                $reference = getNextDocumentReference('offre',  $data['nature']);
                break;
            case 1:
                $reference = getNextDocumentReference('lettre',  $data['nature']);
                break;
            case 2:
                $reference = getNextDocumentReference('promesse',  $data['nature']);
                break;
            case 3:
                $reference = getNextDocumentReference('contrat',  $data['nature']);
                break;
            default:
                $reference = getNextDocumentReference('offre', $data['nature']);
                break;
            }
        return  $reference;
    }
    public function editDDocumentHeader($DDocumentHeader, array $data, $DDocuemntLine)
    {
        $this->updateStep($DDocumentHeader, $data, $DDocuemntLine);
        return $DDocumentHeader;
    }

    public function updateLines($DDocumentHeader, $data, $DDocuemntLine, $step)
    {
        // Wrap delete + recreate in a transaction so a mid-way failure cannot leave the
        // document with its lines deleted and not recreated (data loss).
        DB::transaction(function () use ($DDocumentHeader, $data, $DDocuemntLine, $step) {
            foreach ($DDocumentHeader->documentLines as $line) {
                DDocumentLine::where('id', $line->id)->delete();
            }
            $this->updateLinesDocument($DDocumentHeader, $data['document_lines'], $DDocuemntLine);
            if ($step == 2) {
                $skeleton = $this->getSkeleton($DDocumentHeader);
                $this->generateSkeletonContract($DDocumentHeader, $skeleton);
            }
        });
    }

    public function updateLinesDocument($DDocumentHeader, $dataLines, $DDocuemntLine)
    {
        foreach ($dataLines as $line) {
            $line = $this->hydrateLineDefaults($line);
            $dDocumentLine = new DDocumentLine();
            $property = DProperty::find($line['d_property_id']);
            // Skip lines whose property no longer exists to avoid null property crashes
            if (!$property) {
                continue;
            }
            $propertyHistory = [
                'discription' => 'Offre créé pour le bien ' . $property['entitled'],
                'entitled' => 'Offre créé',
                'color' => 'text-blue-500',
                'date' => dateNow(),
                'creator' => auth()->user()->name,
                'd_property_id' => $property->id,
                'icon' => 'mdi-history'
            ];
            (new DPropertyHistoryService)->addHistory($propertyHistory, new DPropertyHistoty());
            if ($line['discount']) {
                $this->calculStepThree($line, $line['price_unitaire_TTC']);
            }
            $propertyType = PPropertyType::find($property->p_property_type_id);
            $propertyTypeName = $propertyType?->entitled;

            $line['total_fees'] = $line['lotiss_fees'] + $line['trustee_fees'] + $line['folder_fees'] + $line['lawyer_fees'] + $line['others_fees'] + $line['cpf'] + $line['registration_fees'];
            if($propertyTypeName != 'Parking' )
            {
                $partLine = $this->createLine($line, $dDocumentLine, $DDocumentHeader);
            }
            if($propertyTypeName == 'Parking' && isset($partLine) )
            {
                $dDocumentLine->create($line + ['d_document_header_id' => $DDocumentHeader->id , 'line_parent_id' => $partLine->id]);
            }
        }
        $this->calculateTotalDocumentHeader($DDocumentHeader, $DDocuemntLine,  $DDocumentHeader->id);
        return $DDocumentHeader;
    }

    private function hydrateLineDefaults(array $line): array
    {
        return array_merge([
            'discount' => false,
            'lotiss_fees' => 0,
            'trustee_fees' => 0,
            'folder_fees' => 0,
            'lawyer_fees' => 0,
            'others_fees' => 0,
            'cpf' => 0,
            'registration_fees' => 0,
            // 'registration_fees_compl' => 0,
        ], $line);
    }

    public function calculStepThree(&$line, $priceTTC)
    {
        $fees = PFee::all();
        foreach ($fees as $fee) {
            $condition = $fee['condition'];
            eval("\$test = $priceTTC $condition;");
            if ($test) {
                $line['registration_fees'] = (str_contains($fee['registration_fees'], '*')) ? eval("\$price = $priceTTC $fee->cpf;")  : intval($fee['registration_fees']);
                // $line['registration_fees_compl'] = (str_contains($fee['registration_fees'], '*')) ? eval("\$price = $priceTTC $fee->cpf;") : intval($fee['registration_fees_compl']);
                eval("\$price = $priceTTC $fee->cpf;");
                $line['cpf'] = $price;
                break;
            }
        }
    }

    public function deleteDDocumentHeader($DDocumentHeader): void
    {
        $DDocumentHeader->delete();
    }


    public function getDDocumentHeaderById(int $id, DDocumentHeader $DDocumentHeaderModel)
    {
        // Eager-load everything DDocumentLineResource touches. Without this the
        // detail screen fired 3 extra queries per line (property, its type, its images).
        return $DDocumentHeaderModel::where('id', $id)
            ->with([
                'documentLines.property.propertyType',
                'documentLines.property.images',
                'documentLines.parkingLine',
            ])
            ->first();
    }

    public function getDDocumentHeaders(DDocumentHeader $DDocumentHeaderModel, $request)
    {
        $user = auth()->user();
        // FIX #2: use renamed relations to avoid column/relation name collision
        $with = ['client', 'stateInfo', 'natureInfo', 'stepInfo'];
        if ($user->hasRole('commercial')) {
            return getRecords(
                $DDocumentHeaderModel::where('creator_id', $user->id),
                $request->all(),
                $with
            );
        }
        return getRecords(
            $DDocumentHeaderModel,
            $request->all(),
            $with
        );
    }

    public function createLinesDocuement($data, $DDocumentLine, $DDocumentHeader, $documentHeader)
    {
        foreach ($data['document_lines'] as $lineData) {
            $this->createLine($lineData, $DDocumentLine, $documentHeader);
        }
        $this->calculateTotalDocumentHeader($DDocumentHeader, $DDocumentLine, $documentHeader->id);
    }

    public function createLine($lineData, &$DDocumentLine, $documentHeader)
    {
        return $DDocumentLine->create($lineData + ['d_document_header_id' => $documentHeader->id]);
    }

    public function calculateTotalDocumentHeader(
        DDocumentHeader $DDocumentHeader,
        DDocumentLine $DDocumentLine,
        $documentId
    ) {
        $documentLines = $DDocumentLine::where('d_document_header_id', $documentId)->get();
        $montantHT = $documentLines->sum('price_unitaire_HT');
        $montantTTC = $documentLines->sum('price_unitaire_TTC');
        $montantTVA = $documentLines->sum('amount_TVA');
        $montant_HTNet = $documentLines->sum('price_unitaire_HTNet');
        $totalFees = $documentLines->sum('total_fees');
        $DDocumentHeader->find($documentId)->update([
            'amount_HT_total' => $montantHT,
            'amount_TTC_total' => $montantTTC,
            'amount_total' => $montantTTC + $totalFees,
            'amount_TVA_total' => $montantTVA,
            'amount_HTNet_total' => $montant_HTNet,
            'total_fees' => $totalFees,
            'amount_discount' => $montantHT - $montant_HTNet
        ]);
    }
    public function changeNature($document, $nature)
    {
        try {
        $newDocument = $this->createNewDocument($document,$nature);
        $dataEcheances = DDocumentEcheance::where('d_document_header_id', $document->id)->get();
        if(count($dataEcheances))
        {
            $this->transformEcheances($newDocument,$dataEcheances);
        }
        $dataAppointments = DOpointment::where('d_document_header_id', $document->id)->get();
        if(count($dataAppointments))
        {
            $this->transformAppointments($newDocument,$dataAppointments);
        }
        $this->changeTypeClient($newDocument);
        $document->update([
            'transferred' => 1,
        ]);
        return $newDocument;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ModelCreationException("Une erreur inattendue s'est produite.");
        }
    }
    public function changeTypeClient($newDocument)
    {
        $client = DClient::find($newDocument->d_client_id);
        $clientType = PClientType::find($client->p_client_type_id);
        if($clientType->entitled == 'Prospé' )
        {
            $typeClient = PClientType::where('entitled','Client')->first();
            $client->update([
                'p_client_type_id' => $typeClient->id
            ]);
        }
    }
    public function transformAppointments($newDocument,$dataAppointments)
    {
        foreach ($dataAppointments as $dataAppointment) {
            $newAppointment = $dataAppointment->replicate();
            $newAppointment->d_document_header_id = $newDocument->id;
            $newAppointment->save();
        }
        return true;
    }
    public function transformEcheances($newDocument,$dataEcheances)
    {
        foreach ($dataEcheances as $dataEcheance) {
            $newEcheance = $dataEcheance->replicate();
            $newEcheance->d_document_header_id = $newDocument->id;
            $newEcheance->save();
        }
        return true;
    }

    public function createNewDocument($document,$nature)
    {
        try {
        $data = $document->toArray();
        $data['nature'] = $nature;
        $data['state'] = 7;
        $reference = $this->getReference($data);
        $data['reference'] = $reference;
        $data['type_transformed'] = 1;
        $data['document_parent_id'] = $document->id;
        $newDocument = $this->createDDocumentHeader($data,new DDocumentHeader());
        $lines = DDocumentLine::where('d_document_header_id',$document->id)->get()->toArray();
        foreach($lines as $line)
        {
            $line['d_document_header_id'] = $newDocument->id;
            DDocumentLine::create($line);
            $this->changePropertyState($line,$nature);
        }
        } catch (\Exception $e) {
            DB::rollBack();
            throw new ModelCreationException("Une erreur inattendue s'est produite.");
        }
        return $newDocument;
    }
    public function changePropertyState($line,$nature)
    {
        $property = DProperty::find($line['d_property_id']);
        if($nature == 1)
        {
            $property->update([
                'state' => 5
            ]);
            return true;
        }
        $property->update([
            'state' => 6
        ]);
        return true;
    }
    public function changeState($document, $state)
    {
        $document->update([
            'state' => $state
        ]);
        return true;
    }

    public function changeReference($oldNature, $nature)
    {
        switch ($nature) {
            case 1:
                $reference = getNextDocumentReference('promesse', $oldNature, $nature);
                break;
            case 2:
                $reference = getNextDocumentReference('lettre', $oldNature, $nature);
                break;
            case 3:
                $reference = getNextDocumentReference('contrat', $oldNature, $nature);
                break;
        }
        return $reference;
    }

    public function updateStep($DDocumentHeader, $data, $DDocuemntLine)
    {
        $stepObject = getStep($data['step']);
        $step = $stepObject?->step;
        // Guard: an unknown step would silently skip saving (match default => null) and corrupt the wizard flow
        if ($step === null) {
            throw new ModelCreationException("Etape de document invalide.");
        }
        match ($step) {
            0 => $this->updateHeader($DDocumentHeader, $data),
            1, 2 => $this->updateLines($DDocumentHeader, $data, $DDocuemntLine, $step),
            3 => $this->generateSkeletonContract($DDocumentHeader, $data['skeleton']),
            default => null,
        };
        $nextStep = $this->getNextStep($step, $stepObject);
        $DDocumentHeader->update([
            'step'
            => $nextStep
        ]);
    }

    public function updateHeader($DDocumentHeader, $data)
    {
        if ($data['project_ids'] != $DDocumentHeader['project_ids']) {
            $missingValues = array_diff($DDocumentHeader['project_ids'], $data['project_ids']);
            foreach ($missingValues as $missingValue) {
                $properties = DProperty::where('d_project_id', $missingValue)->pluck('id');
                DDocumentLine::whereIn('d_property_id', $properties)
                    ->where('d_document_header_id', $DDocumentHeader['id'])
                    ->delete();
            }
        }
        $DDocumentHeader->update($data);
    }

    public function getDocumentInformation(int $id, DDocumentHeader $DDocumentHeaderModel)
    {
        return $DDocumentHeaderModel::where('id', $id)->first();
    }

    public function getDetailDocument(int $id, DDocumentLine $DDocumentLineModel)
    {
        return $DDocumentLineModel::where('d_document_header_id', $id)->get();
    }



    public function generateSkeletonContract($DDocumentHeader, &$skeleton): void
    {
        $this->addDataToSkeleton($DDocumentHeader, $skeleton);
        $this->showDataInPlaceholders($skeleton, $DDocumentHeader);
        $this->generateJsonContract($DDocumentHeader, $skeleton);
        $this->generateContractPDF($DDocumentHeader);
    }
    public function addDataToSkeleton($DDocumentHeader, &$skeleton)
    {
        $properties = $this->getPropertyLines($DDocumentHeader);
        $echeances = (new DDocumentEcheanceService())->echeanceDocuments($DDocumentHeader->id);
        $this->addArrayDataToSkeleton($skeleton, $properties, 'properties');
        if(count($echeances))
        {
            $this->addArrayDataToSkeleton($skeleton, $echeances, 'echeances');
        }
    }
    // public function getPropertyLines($DDocumentHeader)
    // {
    //     $lines = DDocumentLine::where('d_document_header_id', $DDocumentHeader->id)->get();
    //     $transformedLines = [];
    //     foreach ($lines as $line) {
    //         $lineData[$line->id][] = [
    //             "key" => "Nom de projet",
    //             "value" => $line->project_name,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Nom de bien",
    //             "value" => $line->entitled_property,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "prix unitaire HT",
    //             "value" => $line->price_unitaire_HT,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "remise",
    //             "value" => $line->discount,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "prix unitaire HTNet",
    //             "value" => $line->price_unitaire_HTNet,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "montant tva",
    //             "value" => $line->amount_TVA,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "prix unitaire TTC",
    //             "value" => $line->price_unitaire_TTC,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "lotiss fees",
    //             "value" => $line->lotiss_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "lotiss fees",
    //             "value" => $line->lotiss_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Frais syndic",
    //             "value" => $line->trustee_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Frais dossier",
    //             "value" => $line->folder_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Frais avocat",
    //             "value" => $line->lawyer_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Autres frais",
    //             "value" => $line->others_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Frais d'enregistrement",
    //             "value" => $line->registration_fees,
    //         ];
    //         $lineData[$line->id][] = [
    //             "key" => "Frais d'enregistrement compl",
    //             "value" => $line->registration_fees_compl,
    //         ];
    //     }
    //     $transformedLines = $lineData;
    //     return $transformedLines;
    // }

    public function getPropertyLines($DDocumentHeader)
    {
        $lines = DDocumentLine::where('d_document_header_id', $DDocumentHeader->id)->get();
        $total =  [
            'cpf_total' => $lines->sum('cpf'),
            'lotiss_fees_total' => $lines->sum('lotiss_fees'),
            'trustee_fees_total' => $lines->sum('trustee_fees'),
            'lawyer_fees_total' => $lines->sum('lawyer_fees'),
            'folder_fees_total' => $lines->sum('folder_fees'),
            'others_fees_total' => $lines->sum('others_fees'),
            'registration_fees_total' => $lines->sum('registration_fees'),
            // 'registration_fees_compl_total' => $lines->sum('registration_fees_compl'),
        ];
        return
            [
                'properties' => $lines,
                'fees' => $total
            ];
    }
    public function addArrayDataToSkeleton(
        &$skeleton,
        $data,
        $typeData
    ): void {
        foreach ($skeleton as &$block) {
            if ($block['hasLists']) {
                foreach ($block['fields'] as &$field) {
                    if ($field['type'] === $typeData) {
                        $field['data'] = $data;
                        break;
                    }
                }
            }
        }
    }

    /**
     * Salutation constants used on generated documents.
     *
     * CIVILITY_NEUTRAL is the safe default: it never asserts a gender we cannot
     * prove from the data.
     */
    private const CIVILITY_NEUTRAL = 'Monsieur / Madame';
    private const CIVILITY_FEMALE  = 'Madame';
    private const CIVILITY_MALE    = 'Monsieur';

    /**
     * Single source of truth for the salutation printed on every document.
     *
     * Why we do NOT map a stored 'Mr' to "Monsieur":
     * migration 2026_06_01_000000_add_civility_to_d_clients_table added
     * `civility` with `->default('Mr')`, so every client created before that
     * date was silently backfilled as 'Mr'. The client form also pre-selects
     * 'Mr'. A stored 'Mr' therefore means "nobody ever chose", not "this client
     * is male" - which is why a female client such as "warda" was being
     * addressed as "Monsieur". Only an explicit 'Mme' is trustworthy, because
     * it can only be set deliberately.
     *
     * Once civility holds real data for every client, mapping 'mr' to
     * self::CIVILITY_MALE below is the only change required.
     */
    private function resolveCivility(?string $civility): string
    {
        return match (strtolower(trim((string) $civility))) {
            'mme', 'madame', 'mrs', 'ms' => self::CIVILITY_FEMALE,
            default => self::CIVILITY_NEUTRAL,
        };
    }

    public function showDataInPlaceholders(&$skeleton, $DDocumentHeader)
    {
        $placeholders = $this->placeHolderData($DDocumentHeader);
        $this->migrateLegacyCivility($skeleton, $placeholders['client_civility'] ?? self::CIVILITY_NEUTRAL);
        $this->changeDataPlaceholders($skeleton, $placeholders);
    }

    /**
     * Replace hardcoded "Monsieur"/"Mr / Mrs" in old cached skeletons
     * with dynamic {client_civility} span so changeDataPlaceholders can fill it.
     */
    private function migrateLegacyCivility(array &$skeleton, string $civility): void
    {
        foreach ($skeleton as &$block) {
            foreach ($block['fields'] as &$field) {
                if (is_string($field['data'])) {
                    // Direct replacement of hardcoded text with the actual civility value
                    $field['data'] = str_replace(
                        ['<p>Monsieur,</p>', '<p>Madame,</p>', 'Monsieur, nos salutations', 'Madame, nos salutations'],
                        ['<p>' . $civility . ',</p>', '<p>' . $civility . ',</p>', $civility . ', nos salutations', $civility . ', nos salutations'],
                        $field['data']
                    );
                    $field['data'] = str_replace(
                        ['<b>Monsieur</b>', '<b>Madame</b>'],
                        ['<b>' . $civility . '</b>', '<b>' . $civility . '</b>'],
                        $field['data']
                    );
                    $field['data'] = str_replace('Mr / Mrs :', $civility . ' :', $field['data']);
                    // Handle "Mr :" alone (old format). Derive the abbreviation from the
                    // resolved civility instead of re-deciding gender here, so this helper
                    // can never disagree with resolveCivility().
                    if (strpos($field['data'], 'Mr :') !== false && strpos($field['data'], '{client_civility}') === false) {
                        $abbreviation = match ($civility) {
                            self::CIVILITY_FEMALE => 'Mme',
                            self::CIVILITY_MALE   => 'Mr',
                            default               => 'Mr / Mme',
                        };
                        $field['data'] = preg_replace('/(?<=>)\s*Mr\s*:/', ' ' . $abbreviation . ' :', $field['data']);
                    }
                }
            }
        }
    }
    public function placeHolderData($DDocumentHeader)
    {
        $nature = PNature::where('nature', $DDocumentHeader->nature)->first();
        $documentLine = DDocumentLine::where('d_document_header_id',$DDocumentHeader->id)->get();
        if(isset($documentLine[1]))
        {
            $parking = $this->parkingParagraph($documentLine[1]);
        }
        $projectIds = $DDocumentHeader->project_ids;
        $project = (!empty($projectIds)) ? DProject::where('id', $projectIds[0])->first() : null;
        $amount = number_format($DDocumentHeader['amount_total'] ?? 0, 2, ',', '');
        $letterAmount = $this->numberToWordFrench($amount);
        $firstLine = $documentLine->first();
        return   [
            'society_name' => $DDocumentHeader->creator->name ?? '',
            'date_document' => Carbon::parse($DDocumentHeader->date_document)->format('d/m/Y'),
            'client_name' => $DDocumentHeader->client->name ?? '',
            'client_civility' => $this->resolveCivility($DDocumentHeader->client->civility ?? null),
            'nature_document' => $nature->entitled ?? '',
            'property_name' => $firstLine->entitled_property ?? null,
            'property_number' => $firstLine?->property->number ?? null,
            // {property_type} exists in the skeletons but was never supplied,
            // rendering "de type  de la <projet>" with a hole in the sentence.
            'property_type' => $firstLine?->property?->propertyType?->entitled ?? '',
            'parking' => (isset($parking))?$parking:'',
            'project_name' => $project->entitled ?? null,
            'project_address' => $project->address ?? null,
            'amount_total' => $amount,
            'amount_total_letter' => $letterAmount,
            'date_desistement' => $DDocumentHeader->date_desistement ?? null
        ];
    }

    public function parkingParagraph($parking)
    {
        return "Une place de parking '". $parking->entitled_property."'";
    }

    public function changeDataPlaceholders(&$skeleton, $array)
    {
        $doc = new DOMDocument();
        $doc->encoding = 'UTF-8';
        foreach ($skeleton as &$block) {
            foreach ($block['fields'] as &$field) {
                if (is_string($field['data'])) {
                    @$doc->loadHTML('<?xml encoding="utf-8" ?>' . $field['data']);
                    $body = $doc->getElementsByTagName('body')->item(0);
                    if (!$body) continue;
                    $spanElements = $body->getElementsByTagName('span');
                    foreach ($array as $key => $value) {
                        foreach ($spanElements as $targetElement) {
                            if ($targetElement->getAttribute('class') == "{{$key}}") {
                                if ($targetElement->nodeValue && $value == $targetElement->nodeValue) {
                                    continue;
                                }
                                $targetElement->nodeValue = $value;
                            }
                        }
                    }
                    // Save only the inner HTML of <body>, not the wrapper tags
                    $innerHTML = '';
                    foreach ($body->childNodes as $child) {
                        $innerHTML .= $doc->saveHTML($child);
                    }
                    $field['data'] = $innerHTML;
                }
            }
        }
    }
    public function getNextStep($step, $stepObject)
    {
        return getLastStep()?->step != $step ? getStep(++$step)?->step : $stepObject?->step;
    }
    public function generateJsonContract($dContract, $skeleton)
    {
        $this->generateFileForContract($dContract, 'json', json_encode($skeleton));
        return $skeleton;
    }
    public function generateFileForContract($DDocumentHeader, $extension, $content)
    {
        $pdfName = $DDocumentHeader->reference . '.' . $extension;
        $pdfPath = $this->getPathOfAnyFileForContract($DDocumentHeader);
        Storage::disk('local')->put($pdfPath . '/' . $pdfName, $content, 'private');
    }

    public function getPathOfAnyFileForContract($DDocumentHeader)
    {
        $referenceClient = $DDocumentHeader?->client?->reference;
        return 'Clients/' . $referenceClient . '/Contracts/' . $DDocumentHeader?->reference;
    }

    public function generateContractPDF($DDocumentHeader)
    {
        $skeleton = $this->getGeneratedSkeleton($DDocumentHeader);
        $documentName = $this->getNatureOfDocument($DDocumentHeader->nature);
        $amount = number_format($DDocumentHeader['amount_total'], 2, ',', '');
        $letterAmount = $this->numberToWordFrench($amount);
        $documentLine = DDocumentLine::where('d_document_header_id',$DDocumentHeader->id)->get();
        $pdf = Pdf::loadView(
            '/contracts/'.$documentName.'_pdf',
            [
                "data" => $skeleton,
                "society" => PPreference::first()->pluck('society_name')[0] ?? null,
                "nature" => $DDocumentHeader->natureDocument()->first()->entitled ?? '',
                "image" => PPreference::first()->pluck('image')[0],
                // FIX: merge defaults so nullable fee fields never cause "Undefined array key" in Blade
                'property' => array_merge([
                    'cpf' => 0, 'registration_fees' => 0, 'lotiss_fees' => 0,
                    'trustee_fees' => 0, 'folder_fees' => 0, 'lawyer_fees' => 0,
                    'others_fees' => 0, 'price_unitaire_HT' => 0, 'amount_TVA' => 0,
                    'price_unitaire_TTC' => 0,
                ], $documentLine[0]->toArray()),
                'parking' => ($documentLine[0]->parkingLine)?$documentLine[0]->parkingLine: null,
                'documentHeader' => $DDocumentHeader,
                'amount_total' =>$amount,
                'amount_total_letter' =>$letterAmount
            ]
        );

        $pdfContent = $pdf->output();
        $pdfName = $DDocumentHeader->reference . '.pdf';
        $pdfPath = $this->getPathOfAnyFileForContract($DDocumentHeader);
        Storage::disk('local')->put($pdfPath . '/' . $pdfName, $pdfContent, 'private');
        $this->generateFileForContract($DDocumentHeader, 'pdf', $pdfContent);
    }

    public function getNatureOfDocument($nature)
    {
        switch ($nature) {
            case 0 :
                $name = 'offer';
                break;
            case 1:
                $name = 'letter';
                break;
            case 2:
                $name = 'offer';
                break;
            case 3:
                $name = 'offer';
                break;
            }
        return  $name;
    }

    public function getGeneratedSkeleton($dContract)
    {
        $path = $this->getPathOfAnyFileForContract($dContract)
            . '/' . $dContract->reference . '.json';

        return $this->checkContentOfJsonContract($dContract, $path);
    }

    public function checkContentOfJsonContract($DDocumentHeader, $path)
    {
        if (Storage::exists($path)) {
            $content = Storage::disk('local')->get($path);
            // Strip UTF-8 BOM if present
            $content = preg_replace('/^\x{FEFF}/u', '', $content);
            $skeleton = json_decode($content, true);
        } else {
            $skeleton = null;
        }
        // Fallback to template skeleton if stored JSON was missing or corrupted
        if (!is_array($skeleton)) {
            $skeleton = $this->getSkeleton($DDocumentHeader);
        }
        $this->showDataInPlaceholders($skeleton, $DDocumentHeader);
        return $skeleton;
    }

    public function getSkeleton($DDocumentHeader): array
    {
        $skeletonName = $this->getNatureOfDocument($DDocumentHeader->nature);
        $content = file_get_contents(
            storage_path('Skeletons/skeleton_'.$skeletonName.'.json')
        );
        // Strip UTF-8 BOM if present to avoid json_decode returning null
        $content = preg_replace('/^\x{FEFF}/u', '', $content);
        $decoded = json_decode($content, true);
        if (!is_array($decoded)) {
            throw new \RuntimeException("Invalid skeleton JSON for '{$skeletonName}': " . json_last_error_msg());
        }
        return $decoded;
    }
    public function calculeDocumentHeader($data)
    {
        $calculLines = [];
        $sum_price_unitaire_HTNet = 0;
        $sum_price_unitaire_HT = 0;
        $sum_price_unitaire_TTC = 0;
        $sum_price_discount = 0;
        $sum_registration_fees = 0;
        // $sum_registration_fees_compl = 0;
        $sum_cpf = 0;
        $sum_lotiss_fees = 0;
        $sum_trustee_fees = 0;
        $sum_lawyer_fees = 0;
        $sum_folder_fees = 0;
        $sum_others_fees = 0;
        // Hoisted out of loop: avoid N+1 query on PPreference for every line
        $pref = PPreference::first();
        $tvaPref = $pref ? $pref->pluck('tva')[0] : 0;
        $roundPref = $pref ? $pref->pluck('round')[0] : 3;
        foreach ($data as $line) {
            // Ensure all nullable fee keys exist to prevent Undefined array key errors
            $line = array_merge([
                'cpf'               => 0,
                'registration_fees' => 0,
                'lotiss_fees'       => 0,
                'trustee_fees'      => 0,
                'folder_fees'       => 0,
                'lawyer_fees'       => 0,
                'others_fees'       => 0,
                'registration_fees_compl' => 0,
                'discount'          => 0,
            ], $line);
            $tva = $tvaPref;
            $round = $roundPref;
            $price_unitaire_HTNet = ($line['discount']) ? round($line['price_unitaire_HT'] - ($line['price_unitaire_HT'] *
                ($line['discount'] / 100)), $round) : $line['price_unitaire_HT'];
            $price_unitaire_TTC = ($tva) ? round($price_unitaire_HTNet + ($price_unitaire_HTNet * ($tva / 100)), $round) :
                $price_unitaire_HTNet;
            $sum_price_unitaire_HTNet += $price_unitaire_HTNet;
            $sum_price_unitaire_TTC += $price_unitaire_TTC;
            $sum_price_unitaire_HT += round($line['price_unitaire_HT'], $round);
            $sum_price_discount += round(($line['price_unitaire_HT'] - $price_unitaire_HTNet), $round);
            $sum_cpf += round($line['cpf'], $round);
            $sum_registration_fees += round($line['registration_fees'], $round);
            // $sum_registration_fees_compl += round($line['registration_fees_compl'], $round);
            $sum_lotiss_fees += round($line['lotiss_fees'], $round);
            $sum_trustee_fees += round($line['trustee_fees'], $round);
            $sum_lawyer_fees += round($line['lawyer_fees'], $round);
            $sum_folder_fees += round($line['folder_fees'], $round);
            $sum_others_fees += round($line['others_fees'], $round);
            $line['price_unitaire_HTNet'] = $price_unitaire_HTNet;
            $line['price_unitaire_TTC'] = $price_unitaire_TTC;
            $line['price_discount'] = round(($line['price_unitaire_HT'] - $price_unitaire_HTNet), $round);
            $line['amount_TVA'] = round(($price_unitaire_TTC - $price_unitaire_HTNet), $round);
            $calculLines['lines'][] = $line;
        }
        $totalFees = $sum_cpf + $sum_registration_fees + $sum_lotiss_fees + $sum_trustee_fees
            + $sum_lawyer_fees + $sum_folder_fees + $sum_others_fees;
        $calculLines['total'] = [
            'amount_HTNet_total' => $sum_price_unitaire_HTNet,
            'amount_TTC_total' => $sum_price_unitaire_TTC,
            'amount_discount' => $sum_price_discount,
            'amount_tva' => $sum_price_unitaire_TTC - $sum_price_unitaire_HTNet,
            'total_fees' => $totalFees,
            'amount_total' => $totalFees + $sum_price_unitaire_TTC,
            'amount_HT_total' => $sum_price_unitaire_HT
        ];
        return $calculLines;
    }

    public function createAppointment($document, $data)
    {
        $data['d_client_id'] = $document->d_client_id;
        $data['d_document_header_id'] = $document->id;
        $appointment = (new DOpointmentService())->createDOpointment($data, new DOpointment());
        return $appointment;
    }

    public function documentAppointments($id)
    {
        return DOpointment::where('d_document_header_id', $id)->get();
    }
    public function propertyDocument($id,$request)
    {
        if($request['paginated'] == true)
        {
            return DDocumentHeader::whereHas('documentLines', function ($query) use ($id) {
                $query->where('d_property_id', $id);
            })->paginate(defaultPagination());
        }
        return DDocumentHeader::whereHas('documentLines', function ($query) use ($id) {
            $query->where('d_property_id', $id);
        })->get();
    }
    public function addDocuments($data,$document)
    {
        $this->addFiles($document,$data['files']);

    }

    public function addFiles($document,$files)
    {
        foreach($files as $file)
        {
            (new DDocumentService())->createDDocument($file,$document);
        }
    }

    public function documentFiles(DDocumentHeader $dDocumentHeader)
    {
        return $dDocumentHeader->documents;
    }

    public function numberToWordFrench($num = '')
    {
    $num = (string)((int)$num);

    if ((int)($num) && ctype_digit($num)) {
        $words = array();

        $num = str_replace(array(',', ' '), '', trim($num));

        $list1 = array('', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept',
            'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze',
            'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf');

        $list2 = array('', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante',
            'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix');

        $list3 = array('', 'mille', 'million', 'milliard', 'billion',
            'quadrillion', 'quintillion', 'sextillion', 'septillion',
            'octillion', 'nonillion', 'décillion', 'undécillion',
            'duodécillion', 'trédécillion', 'quattuordécillion',
            'quindecillion', 'sexdécillion', 'septendécillion',
            'octodécillion', 'novemdécillion', 'vigintillion');

        $num_length = strlen($num);
        $levels = (int)(($num_length + 2) / 3);
        $max_length = $levels * 3;
        $num = substr('00' . $num, -$max_length);
        $num_levels = str_split($num, 3);

        foreach ($num_levels as $num_part) {
            $levels--;
            $hundreds = (int)($num_part / 100);
            $hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' Cent' . ($hundreds == 1 ? '' : 's') . ' ' : '');
            $tens = (int)($num_part % 100);
            $singles = '';

            if ($tens < 20) {
                $tens = ($tens ? ' ' . $list1[$tens] . ' ' : '');
            } else {
                $tens = (int)($tens / 10);
                $tens = ' ' . $list2[$tens] . ' ';
                $singles = (int)($num_part % 10);
                $singles = ' ' . $list1[$singles] . ' ';
            }
            $words[] = $hundreds . $tens . $singles . (($levels && (int)($num_part)) ? ' ' . $list3[$levels] . ' ' : '');
        }
        $commas = count($words);
        if ($commas > 1) {
            $commas = $commas - 1;
        }

        $words = implode(', ', $words);

        $words = trim(str_replace(' ,', ',', ucwords($words)), ', ');
        if ($commas) {
            $words = str_replace(',', ' et', $words);
        }

        return $words;
    } elseif (!(int)$num) {
        return 'Zéro';
    }
    return '';
}

}
