<?php

namespace App\Console\Commands;

use App\Models\DBloc;
use App\Models\DProject;
use App\Models\DProperty;
use App\Models\PPropertyType;
use App\Services\XlsxImportServices\ImportResult;
use App\Services\XlsxImportServices\XlsxPropertyImportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * php artisan app:import-properties-xlsx [options]
 *
 * Options:
 *   --file=PATH        Path to xlsx (default: public/xlsx/AGATE_Tableau_15_Prix_de_Vente.xlsx)
 *   --project-id=ID    Attach to existing project instead of creating one
 *   --force            Upsert properties that already exist (matched by reference)
 *   --dry-run          Parse and validate without touching the database
 *
 * Observer note:
 *   DPropertyObserver::creating() auto-generates references in BIExxxx format.
 *   We use saveQuietly() to suppress all model events/observers so that the xlsx
 *   source reference (AGATE-AR1 etc.) is preserved for idempotent re-runs.
 */
class ImportPropertiesFromXlsx extends Command
{
    protected $signature = 'app:import-properties-xlsx
        {--file=        : Relative-to-project-root or absolute path to the xlsx file}
        {--project-id=  : Attach all properties to this existing project ID}
        {--force        : Upsert instead of skip on duplicate reference}
        {--dry-run      : Parse and validate only, no DB writes}';

    protected $description = 'Import appartements and villas from an XLSX pricing sheet (Tableau 15) into d_properties';

    public function __construct(private readonly XlsxPropertyImportService $importer)
    {
        parent::__construct();
    }

    // ─────────────────────────────────────────────────────────────────────
    // Entry point
    // ─────────────────────────────────────────────────────────────────────

    public function handle(): int
    {
        $file = $this->resolveFilePath();
        if (! $file) {
            return self::FAILURE;
        }

        $this->line('');
        $this->line("Parsing: {$file}");

        try {
            $result = $this->importer->parse($file);
        } catch (Throwable $e) {
            $this->error("Could not open/parse file: {$e->getMessage()}");
            return self::FAILURE;
        }

        $this->line("    Residence      : {$result->projectTitle}");
        $this->line("    Appartements   : {$result->appartementCount()}");
        $this->line("    Villas         : {$result->villaCount()}");

        if ($result->hasErrors()) {
            $this->displayErrors($result->errors);
            if (! $this->confirm('Parsing produced warnings. Continue?', true)) {
                return self::FAILURE;
            }
        }

        if ($this->option('dry-run')) {
            $this->warn('--dry-run: no data was written.');
            $this->printPreview($result);
            return self::SUCCESS;
        }

        try {
            $stats = [];
            DB::transaction(function () use ($result, &$stats) {
                $project               = $this->resolveProject($result);
                [$typeAppt, $typeVilla] = $this->resolvePropertyTypes();
                $blocs                 = $this->resolveBlocs($project, $result->blocs());

                $stats = [
                    'project'       => $project->entitled,
                    'appt_created'  => 0,
                    'appt_updated'  => 0,
                    'appt_skipped'  => 0,
                    'villa_created' => 0,
                    'villa_updated' => 0,
                    'villa_skipped' => 0,
                ];

                $this->line('');
                $this->line('  Importing appartements...');
                $this->withProgressBar($result->appartements, function (array $row) use ($project, $blocs, $typeAppt, &$stats) {
                    $outcome = $this->upsertProperty($row, $project->id, $blocs[$row['bloc'] ?? ''] ?? null, $typeAppt->id);
                    $stats['appt_' . $outcome]++;
                });

                $this->line('');
                $this->line('  Importing villas...');
                $this->withProgressBar($result->villas, function (array $row) use ($project, $typeVilla, &$stats) {
                    $outcome = $this->upsertProperty($row, $project->id, null, $typeVilla->id);
                    $stats['villa_' . $outcome]++;
                });
            });

            $this->line('');
            $this->printSummary($stats);
        } catch (Throwable $e) {
            $this->line('');
            $this->error("Import failed: {$e->getMessage()}");
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    // ─────────────────────────────────────────────────────────────────────
    // Core DB helpers
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Create or update a single property.
     *
     * Uses saveQuietly() to suppress model events (including DPropertyObserver::creating)
     * so the xlsx reference is stored as-is instead of being overwritten by auto-increment.
     *
     * Returns 'created' | 'updated' | 'skipped'.
     */
    private function upsertProperty(
        array $row,
        int   $projectId,
        ?int  $blocId,
        int   $propertyTypeId
    ): string {
        $existing = DProperty::where('reference', $row['reference'])->first();

        if ($existing && ! $this->option('force')) {
            return 'skipped';
        }

        $payload = [
            'entitled'           => $row['entitled'],
            'description'        => $this->buildDescription($row),
            'd_project_id'       => $projectId,
            'd_bloc_id'          => $blocId,
            'p_property_type_id' => $propertyTypeId,
            'surface'            => $row['surface_ho'] !== null ? (string) $row['surface_ho'] : null,
            'covered_surface'    => $row['surface_pl'] !== null ? (string) $row['surface_pl'] : null,
            'selling_price'      => $row['pv_total_ht'],
            'various_price'      => $row['pv_ht_dep'],
            'm_price'            => $row['pv_ttc_m2'],
            'floor'              => $row['niveau'],
            'piece_number'       => $row['type'],
            'state'              => 4,
            'reference'          => $row['reference'],
        ];

        if ($existing) {
            // saveQuietly() bypasses all model observers and events.
            $existing->fill($payload)->saveQuietly();
            return 'updated';
        }

        // saveQuietly() bypasses DPropertyObserver::creating() which would overwrite
        // our AGATE-* reference with the auto-generated BIExxxx sequence.
        $property = new DProperty($payload);
        $property->saveQuietly();

        return 'created';
    }

    // ─────────────────────────────────────────────────────────────────────
    // Resolution helpers  (idempotent - always firstOrCreate)
    // ─────────────────────────────────────────────────────────────────────

    private function resolveProject(ImportResult $result): DProject
    {
        if ($id = $this->option('project-id')) {
            $project = DProject::findOrFail((int) $id);
            $this->line("  Using existing project #{$project->id}: {$project->entitled}");
            return $project;
        }

        // The service now parses "AGATE" (first segment) as the residence name.
        // firstOrCreate by reference="AGATE" so repeated runs always find the same project.
        [$project, $created] = $this->firstOrCreateVerbose(
            DProject::class,
            ['reference' => $result->projectTitle],
            [
                'entitled'      => 'Residence ' . $result->projectTitle,
                'description'   => 'Projet des lots HSC 1-11-2 et 1-11-4 - Jardins de Carthage',
                'city'          => 'Carthage',
                'address'       => 'Jardins de Carthage',
                'tf_number'     => 'HSC 1-11-2 ET 1-11-4',
                'floors_number' => '3',
                'zip_code'      => 2016,
                'state'         => 4,
            ]
        );

        return $project;
    }

    private function resolvePropertyTypes(): array
    {
        [$typeAppt]  = $this->firstOrCreateVerbose(PPropertyType::class, ['entitled' => 'Appartement'], ['description' => 'Appartement residentiel']);
        [$typeVilla] = $this->firstOrCreateVerbose(PPropertyType::class, ['entitled' => 'Villa'],       ['description' => 'Villa residentielle']);
        return [$typeAppt, $typeVilla];
    }

    private function resolveBlocs(DProject $project, array $blocLabels): array
    {
        $map = [];
        foreach ($blocLabels as $label) {
            [$bloc] = $this->firstOrCreateVerbose(
                DBloc::class,
                ['entitled' => "Bloc {$label}", 'd_project_id' => $project->id],
                ['description' => "Bloc {$label} - {$project->entitled}"]
            );
            $map[$label] = $bloc->id;
        }
        return $map;
    }

    private function firstOrCreateVerbose(string $model, array $search, array $defaults = []): array
    {
        $instance = $model::firstOrCreate($search, $defaults);
        $created  = $instance->wasRecentlyCreated;
        $label    = class_basename($model);
        $name     = $instance->entitled ?? $instance->id;
        $verb     = $created ? '[CREATED]' : '[FOUND]  ';
        $this->line("  {$verb} {$label}: {$name}  (id:{$instance->id})");
        return [$instance, $created];
    }

    // ─────────────────────────────────────────────────────────────────────
    // File resolution
    // ─────────────────────────────────────────────────────────────────────

    private function resolveFilePath(): ?string
    {
        $opt = $this->option('file');

        $candidates = array_filter([
            $opt ?: null,
            $opt ? base_path($opt) : null,
            public_path('xlsx/AGATE_Tableau_15_Prix_de_Vente.xlsx'),
        ]);

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return realpath($path);
            }
        }

        $this->error('xlsx file not found. Use --file=path/to/file.xlsx or place it in public/xlsx/.');
        return null;
    }

    // ─────────────────────────────────────────────────────────────────────
    // Output helpers
    // ─────────────────────────────────────────────────────────────────────

    private function buildDescription(array $row): string
    {
        $parts = [];
        if ($row['type'])            { $parts[] = "Type: {$row['type']}"; }
        if ($row['categorie'])       { $parts[] = "Categorie: {$row['categorie']}"; }
        if ($row['bloc'])            { $parts[] = "Bloc: {$row['bloc']}"; }
        if ($row['niveau'] !== null) { $parts[] = "Niveau: {$row['niveau']}"; }
        return implode(' | ', $parts);
    }

    private function displayErrors(array $errors): void
    {
        $this->line('');
        $this->warn('Parsing warnings:');
        foreach ($errors as $e) {
            $this->warn("  Row {$e['row']}: {$e['message']}");
        }
    }

    private function printPreview(ImportResult $result): void
    {
        $this->line('');
        $this->line('-- Appartements preview (first 5) --');
        $rows = collect($result->appartements)->take(5)->map(fn ($r) => [
            $r['reference'], $r['bloc'], $r['niveau'], $r['type'],
            $r['surface_pl'],
            number_format((float) ($r['pv_total_ht'] ?? 0), 0, '.', ' '),
        ])->toArray();
        $this->table(['Reference', 'Bloc', 'Niveau', 'Type', 'PL m2', 'PV Total HT'], $rows);

        if (! empty($result->villas)) {
            $this->line('-- Villas preview --');
            $rows = collect($result->villas)->map(fn ($r) => [
                $r['reference'], $r['type'], $r['categorie'],
                $r['surface_pl'],
                number_format((float) ($r['pv_total_ht'] ?? 0), 0, '.', ' '),
            ])->toArray();
            $this->table(['Reference', 'Type', 'Categorie', 'PL m2', 'PV Total HT'], $rows);
        }
    }

    private function printSummary(array $stats): void
    {
        $this->line('');
        $this->info('=== IMPORT SUMMARY ===');
        $this->info("  Project     : {$stats['project']}");
        $this->info("  Appartements: created={$stats['appt_created']}  updated={$stats['appt_updated']}  skipped={$stats['appt_skipped']}");
        $this->info("  Villas      : created={$stats['villa_created']}  updated={$stats['villa_updated']}  skipped={$stats['villa_skipped']}");
        $this->info('======================');
        $this->line('');
    }
}
