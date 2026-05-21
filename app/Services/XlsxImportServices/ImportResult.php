<?php

namespace App\Services\XlsxImportServices;

/**
 * Immutable DTO returned by XlsxPropertyImportService::parse().
 *
 * Each appartement/villa entry is an array shaped as:
 *  [
 *    'row'            => int,       // Excel source row for tracing
 *    'reference'      => string,    // e.g. "AGATE-AR1"
 *    'entitled'       => string,    // e.g. "AR1"
 *    'bloc'           => string|null, // "A" | "B" | null
 *    'niveau'         => string|null, // "0","1","2","3" | null
 *    'type'           => string|null, // "D-S+3","S+2"… | "VILLA"
 *    'categorie'      => string|null, // "A","B","C"
 *    'surface_ho'     => float|null,  // H.O m²
 *    'surface_pl'     => float|null,  // PL m²
 *    'pv_ht_apt'      => float|null,  // PV HT appartement seul
 *    'dep_box'        => float|null,  // surface box
 *    'dep_parking'    => float|null,  // surface parking
 *    'pv_ht_dep'      => float|null,  // PV HT dépendance
 *    'pv_total_ht'    => float|null,  // PV TOTAL HT
 *    'pv_ttc'         => float|null,  // PV TTC
 *    'pv_ttc_m2'      => float|null,  // PV TTC / m²
 *    'tva_rate'       => float,       // 0.19 | 0.13
 *    'is_villa'       => bool,
 *  ]
 */
final class ImportResult
{
    public readonly string $projectTitle;

    /** @var array<int,array<string,mixed>> */
    public readonly array $appartements;

    /** @var array<int,array<string,mixed>> */
    public readonly array $villas;

    /** @var array<int,array{row:int,message:string}> */
    public readonly array $errors;

    public function __construct(
        string $projectTitle,
        array  $appartements,
        array  $villas,
        array  $errors
    ) {
        $this->projectTitle  = $projectTitle;
        $this->appartements  = $appartements;
        $this->villas        = $villas;
        $this->errors        = $errors;
    }

    public function appartementCount(): int
    {
        return count($this->appartements);
    }

    public function villaCount(): int
    {
        return count($this->villas);
    }

    public function hasErrors(): bool
    {
        return ! empty($this->errors);
    }

    /** Unique bloc labels found in the appartements section (e.g. ["A","B"]). */
    public function blocs(): array
    {
        return collect($this->appartements)
            ->pluck('bloc')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
