<?php

namespace Tests\Feature;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Regression guard for the "SQLSTATE[42S22] 1054 - unknown column" family of bugs.
 *
 * DProperty::$fillable declared 'number' while d_properties had no such column.
 * Every ModelFilter::search() built its WHERE clause from getFillable(), so the
 * biens list and the article picker returned a 500 on every keystroke.
 *
 * ModelFilters are now schema-aware (see SearchesSchemaColumns), but a fillable
 * attribute with no column is still a latent bug: any create()/update() that
 * receives that key blows up at insert time. This test fails the build as soon
 * as a new drift appears.
 */
class FillableMatchesSchemaTest extends TestCase
{
    /**
     * Drifts that pre-date this test and require a product decision, not a
     * mechanical fix. Remove entries as they get resolved - never add to this
     * list to silence a new failure.
     *
     * - DProject: StoreDProjectRequest/UpdateDProjectRequest validate these fee
     *   fields and DPropertyService reads $project->lotiss_fees to seed a bien's
     *   fees, but d_projects has no such columns. Either migrate them or drop
     *   the validation rules and the DPropertyService fallback.
     * - PPermissionRole: the p_permission_roles table has no migration at all
     *   (superseded by Spatie). UserController::assignPermissions() still writes
     *   to it.
     *
     * @var array<class-string, array<int, string>>
     */
    private array $knownDrift = [
        \App\Models\DProject::class => [
            'availability',
            'lotiss_fees',
            'trustee_fees',
            'folder_fees',
            'lawyer_fees',
            'others_fees',
        ],
        \App\Models\PPermissionRole::class => [
            'p_permission_id',
            'p_role_id',
            'spatie_permission_id',
        ],
    ];

    public function test_every_fillable_attribute_has_a_matching_column(): void
    {
        $drift = [];

        foreach ($this->models() as $model) {
            $table = $model->getTable();
            $columns = Schema::connection($model->getConnectionName())->getColumnListing($table);

            if ($columns === []) {
                // Table missing entirely - reported through the drift list below.
                $columns = [];
            }

            $missing = array_values(array_diff(
                $model->getFillable(),
                $columns,
                $this->knownDrift[get_class($model)] ?? []
            ));

            if ($missing !== []) {
                $drift[] = get_class($model) . ' [' . $table . '] -> ' . implode(', ', $missing);
            }
        }

        $this->assertSame([], $drift, PHP_EOL . 'Fillable attributes without a database column:'
            . PHP_EOL . implode(PHP_EOL, $drift) . PHP_EOL
            . 'Add a migration for them, or remove them from $fillable.');
    }

    /**
     * A relation named exactly like a column silently overwrites that column
     * during serialisation (relationsToArray runs after attributesToArray).
     * The codebase already hit this with state/stateInfo on DProperty and
     * DDocumentHeader - this keeps it from happening again.
     */
    public function test_no_relation_shadows_a_database_column(): void
    {
        $collisions = [];

        foreach ($this->models() as $model) {
            $columns = Schema::connection($model->getConnectionName())
                ->getColumnListing($model->getTable());

            foreach ($columns as $column) {
                if (! method_exists($model, $column)) {
                    continue;
                }

                $method = new \ReflectionMethod($model, $column);
                if ($method->getNumberOfRequiredParameters() > 0) {
                    continue;
                }

                try {
                    $result = $model->{$column}();
                } catch (\Throwable $e) {
                    continue;
                }

                if ($result instanceof \Illuminate\Database\Eloquent\Relations\Relation) {
                    $collisions[] = get_class($model) . '::' . $column . '() shadows column ' . $column;
                }
            }
        }

        $this->assertSame([], $collisions, PHP_EOL . implode(PHP_EOL, $collisions));
    }

    /**
     * @return array<int, Model>
     */
    private function models(): array
    {
        $models = [];

        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\' . basename($file, '.php');

            if (! class_exists($class)) {
                continue;
            }

            $instance = new $class;

            if ($instance instanceof Model) {
                $models[] = $instance;
            }
        }

        return $models;
    }
}
