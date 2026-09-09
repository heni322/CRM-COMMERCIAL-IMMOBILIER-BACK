<?php

namespace App\ModelFilters\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * FIX: "SQLSTATE[42S22]: Column not found: 1054 Champ 'number' inconnu dans where clause".
 *
 * Every ModelFilter::search() in this project builds its WHERE clause from
 * $model->getFillable(). $fillable is a mass-assignment whitelist, NOT a schema
 * description. As soon as an attribute is declared fillable without a matching
 * migration (DProperty::$fillable contained 'number', d_properties has no such
 * column), every single search request returned a 500.
 *
 * This trait derives the searchable columns from the real table schema
 * (fillable INTERSECT actual columns), so any future fillable/schema drift
 * degrades the search silently instead of taking the endpoint down.
 *
 * Usage inside a ModelFilter:
 *
 *     use SearchesSchemaColumns;
 *
 *     public function search($value)
 *     {
 *         $columns = $this->searchableColumns();
 *
 *         return $this->where(function (Builder $query) use ($columns, $value) {
 *             $this->applyColumnSearch($query, $value, $columns);
 *         });
 *     }
 */
trait SearchesSchemaColumns
{
    /**
     * In-memory cache of the column listing, keyed by "connection:table".
     * Kept per-request on purpose: no persistent cache to invalidate after a migration.
     *
     * @var array<string, array<int, string>>
     */
    protected static array $schemaColumnsCache = [];

    /**
     * Columns that are BOTH mass-assignable and physically present in the table.
     *
     * @return array<int, string>
     */
    protected function searchableColumns(?Model $model = null): array
    {
        $model = $model ?: $this->getModel();

        return array_values(array_intersect(
            $model->getFillable(),
            $this->tableColumns($model)
        ));
    }

    /**
     * Apply an OR LIKE %value% over the given columns.
     *
     * @param  array<int, string>  $columns
     */
    protected function applyColumnSearch(Builder $query, string $value, array $columns): Builder
    {
        foreach ($columns as $column) {
            $query->orWhere($column, 'LIKE', '%' . $value . '%');
        }

        return $query;
    }

    /**
     * @return array<int, string>
     */
    private function tableColumns(Model $model): array
    {
        $connection = $model->getConnectionName();
        $key = ($connection ?: 'default') . ':' . $model->getTable();

        if (! isset(static::$schemaColumnsCache[$key])) {
            static::$schemaColumnsCache[$key] = Schema::connection($connection)
                ->getColumnListing($model->getTable());
        }

        return static::$schemaColumnsCache[$key];
    }
}
