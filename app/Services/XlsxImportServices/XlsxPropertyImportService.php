<?php

namespace App\Services\XlsxImportServices;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

/**
 * Parses an XLSX pricing sheet (Tableau n°15 – Calcul du Prix de Vente des Locaux)
 * and returns a typed ImportResult DTO.
 *
 * Compatible with PhpSpreadsheet 1.x, 2.x and 3.x+.
 *
 * Key design decisions:
 *  - Uses Coordinate::stringFromColumnIndex() instead of removed getCellByColumnAndRow().
 *  - Loads with ReadDataOnly=true so cell reads are fast (no formula evaluation).
 *  - pv_total_ht / pv_ttc / pv_ttc_m2 are COMPUTED from source values in PHP,
 *    not read from formula-cell cache (which may be 0 if not pre-calculated by Excel).
 *  - Villa detection runs BEFORE appartement detection because villa rows also
 *    carry a numeric N° (1-4) in col-A that would otherwise be mis-classified.
 *  - extractProjectTitle() reads the FIRST segment of the title row (before the
 *    first "—"), which gives "AGATE" — the residence/project name.
 *
 * Column mapping (1-based integer index → letter):
 *  A=1  N°          | B=2  Bloc     | C=3  Niveau   | D=4  Désig
 *  E=5  Type        | F=6  Catég    | G=7  H.O      | H=8  PL
 *  I=9  PV HT apt   | J=10 box      | K=11 parking  | L=12 PV HT dep
 *  M=13 PV TOTAL HT | N=14 PV TTC   | O=15 PV TTC/m²
 */
class XlsxPropertyImportService
{
    private const COL_NUM      = 1;   // A – N°
    private const COL_BLOC     = 2;   // B – Bloc
    private const COL_NIVEAU   = 3;   // C – Niveau
    private const COL_DESIG    = 4;   // D – Désignation
    private const COL_TYPE     = 5;   // E – Type
    private const COL_CATEG    = 6;   // F – Catégorie
    private const COL_HO       = 7;   // G – Surface H.O
    private const COL_PL       = 8;   // H – Surface PL
    private const COL_PV_HT    = 9;   // I – PV HT appartement (source)
    private const COL_BOX      = 10;  // J – Surface box
    private const COL_PARKING  = 11;  // K – Surface parking
    private const COL_DEP_PV   = 12;  // L – PV HT dépendance (source)

    // ─────────────────────────────────────────────────────────────────────
    // Public API
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Load and parse the xlsx file. Returns an immutable ImportResult DTO.
     *
     * @throws \Exception When PhpSpreadsheet cannot open the file.
     */
    public function parse(string $filePath): ImportResult
    {
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet  = $reader->load($filePath);

        $ws     = $spreadsheet->getActiveSheet();
        $maxRow = $ws->getHighestDataRow();

        $projectTitle = $this->extractProjectTitle($ws);
        $appartements = [];
        $villas       = [];
        $errors       = [];

        for ($row = 1; $row <= $maxRow; $row++) {
            try {
                // Villa check MUST come first: villa rows have N°=1-4 in col-A
                // which also satisfies isAppartementRow().
                if ($this->isVillaRow($ws, $row)) {
                    $villas[] = $this->parseVilla($ws, $row);
                } elseif ($this->isAppartementRow($ws, $row)) {
                    $appartements[] = $this->parseAppartement($ws, $row);
                }
            } catch (Throwable $e) {
                $errors[] = ['row' => $row, 'message' => $e->getMessage()];
            }
        }

        return new ImportResult($projectTitle, $appartements, $villas, $errors);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Row-type detection
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Appartement row: col-A holds a positive integer AND col-B is "A"|"B".
     * The bloc guard prevents total rows and villa rows from being mis-classified.
     */
    private function isAppartementRow(Worksheet $ws, int $row): bool
    {
        $num  = $this->raw($ws, $row, self::COL_NUM);
        $bloc = strtoupper(trim((string) $this->raw($ws, $row, self::COL_BLOC)));

        if (! is_numeric($num) || (int) $num <= 0) {
            return false;
        }
        return in_array($bloc, ['A', 'B'], true);
    }

    /**
     * Villa row: col-D starts with "V" AND col-E equals "VILLA".
     */
    private function isVillaRow(Worksheet $ws, int $row): bool
    {
        $desig = strtoupper(trim((string) $this->raw($ws, $row, self::COL_DESIG)));
        $type  = strtoupper(trim((string) $this->raw($ws, $row, self::COL_TYPE)));

        return str_starts_with($desig, 'V') && $type === 'VILLA';
    }

    // ─────────────────────────────────────────────────────────────────────
    // Row parsers
    // ─────────────────────────────────────────────────────────────────────

    private function parseAppartement(Worksheet $ws, int $row): array
    {
        $desig     = trim((string) $this->raw($ws, $row, self::COL_DESIG));
        $pvHtApt   = $this->num($ws, $row, self::COL_PV_HT);
        $pvHtDep   = $this->num($ws, $row, self::COL_DEP_PV);
        $surfacePl = $this->num($ws, $row, self::COL_PL);
        $tvaRate   = 0.19;

        // Compute derived totals in PHP — avoids xlsx formula-cache dependency.
        $pvTotalHt = ($pvHtApt ?? 0) + ($pvHtDep ?? 0);
        $pvTtc     = $pvTotalHt > 0 ? round($pvTotalHt * (1 + $tvaRate)) : null;
        $pvTtcM2   = ($pvTtc > 0 && $surfacePl > 0) ? round($pvTtc / $surfacePl) : null;

        return [
            'row'         => $row,
            'reference'   => 'AGATE-' . strtoupper($desig),
            'entitled'    => $desig,
            'bloc'        => $this->str($ws, $row, self::COL_BLOC),
            'niveau'      => $this->str($ws, $row, self::COL_NIVEAU),
            'type'        => $this->str($ws, $row, self::COL_TYPE),
            'categorie'   => $this->str($ws, $row, self::COL_CATEG),
            'surface_ho'  => $this->num($ws, $row, self::COL_HO),
            'surface_pl'  => $surfacePl,
            'pv_ht_apt'   => $pvHtApt,
            'dep_box'     => $this->num($ws, $row, self::COL_BOX),
            'dep_parking' => $this->num($ws, $row, self::COL_PARKING),
            'pv_ht_dep'   => $pvHtDep,
            'pv_total_ht' => $pvTotalHt > 0 ? $pvTotalHt : null,
            'pv_ttc'      => $pvTtc,
            'pv_ttc_m2'   => $pvTtcM2,
            'tva_rate'    => $tvaRate,
            'is_villa'    => false,
        ];
    }

    private function parseVilla(Worksheet $ws, int $row): array
    {
        $desig     = trim((string) $this->raw($ws, $row, self::COL_DESIG));
        $pvHtApt   = $this->num($ws, $row, self::COL_PV_HT);
        $surfacePl = $this->num($ws, $row, self::COL_PL);
        $tvaRate   = 0.13;

        $pvTotalHt = $pvHtApt ?? 0;
        $pvTtc     = $pvTotalHt > 0 ? round($pvTotalHt * (1 + $tvaRate)) : null;
        $pvTtcM2   = ($pvTtc > 0 && $surfacePl > 0) ? round($pvTtc / $surfacePl) : null;

        return [
            'row'         => $row,
            'reference'   => 'AGATE-' . strtoupper($desig),
            'entitled'    => $desig,
            'bloc'        => null,
            'niveau'      => null,
            'type'        => 'VILLA',
            'categorie'   => $this->str($ws, $row, self::COL_CATEG),
            'surface_ho'  => $this->num($ws, $row, self::COL_HO),
            'surface_pl'  => $surfacePl,
            'pv_ht_apt'   => $pvHtApt,
            'dep_box'     => null,
            'dep_parking' => null,
            'pv_ht_dep'   => null,
            'pv_total_ht' => $pvTotalHt > 0 ? $pvTotalHt : null,
            'pv_ttc'      => $pvTtc,
            'pv_ttc_m2'   => $pvTtcM2,
            'tva_rate'    => $tvaRate,
            'is_villa'    => true,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // Cell accessors  (PhpSpreadsheet 1.x / 2.x / 3.x+ compatible)
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Read the raw/cached value of cell at (row, 1-based column index).
     *
     * Coordinate::stringFromColumnIndex() converts integer to letter notation
     * (1→A, 2→B, …), replacing the removed getCellByColumnAndRow() API.
     */
    private function raw(Worksheet $ws, int $row, int $col): mixed
    {
        $letter = Coordinate::stringFromColumnIndex($col);
        return $ws->getCell("{$letter}{$row}")->getValue();
    }

    private function str(Worksheet $ws, int $row, int $col): ?string
    {
        $v = $this->raw($ws, $row, $col);
        if ($v === null || $v === '') {
            return null;
        }
        return trim((string) $v);
    }

    private function num(Worksheet $ws, int $row, int $col): ?float
    {
        $v = $this->raw($ws, $row, $col);

        if ($v === null || $v === '') {
            return null;
        }
        if (is_numeric($v)) {
            return (float) $v;
        }
        // Strip thousand-separator spaces / non-breaking spaces from formatted cells.
        $v = preg_replace('/[\s\x{00A0}]+/u', '', (string) $v);
        return is_numeric($v) ? (float) $v : null;
    }

    // ─────────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Extract the residence/project name from row 1.
     *
     * The title row is structured as:
     *   "AGATE — ETUDE COMMERCIALE — PROJET DES LOTS HSC 1-11-2 ET 1-11-4 — JARDINS DE CARTHAGE"
     *
     * We take the FIRST segment (before the first "—") which gives "AGATE" —
     * the actual residence name used as the project identifier in the CRM.
     */
    private function extractProjectTitle(Worksheet $ws): string
    {
        $letter = Coordinate::stringFromColumnIndex(self::COL_NUM); // "A"
        $raw    = trim((string) $ws->getCell("{$letter}1")->getValue());

        if (str_contains($raw, '—')) {
            $parts = array_map('trim', explode('—', $raw));
            return $parts[0];   // "AGATE"
        }

        return $raw ?: 'AGATE';
    }
}
