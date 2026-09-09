<?php

namespace App\ModelFilters;

use App\ModelFilters\Concerns\SearchesSchemaColumns;
use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class DPropertyFilter extends ModelFilter
{
    use SearchesSchemaColumns;

    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    /**
     * FIX: this used to iterate over getModel()->getFillable() directly, which
     * included 'number' - an attribute that has no column in d_properties.
     * MySQL then rejected the whole query with
     * "1054 Champ 'number' inconnu dans where clause" and the biens list /
     * article picker returned a 500 on every keystroke.
     *
     * searchableColumns() intersects $fillable with the real table schema.
     */
    public function search($value)
    {
        $columns = $this->searchableColumns();

        return $this->where(function (Builder $query) use ($columns, $value) {
            $this->applyColumnSearch($query, $value, $columns);

            // Let the user search a bien by its project / bloc / type label too.
            $query->orWhereHas('project', function (Builder $query) use ($value) {
                $query->where('entitled', 'LIKE', '%' . $value . '%');
            })->orWhereHas('bloc', function (Builder $query) use ($value) {
                $query->where('entitled', 'LIKE', '%' . $value . '%');
            })->orWhereHas('propertyType', function (Builder $query) use ($value) {
                $query->where('entitled', 'LIKE', '%' . $value . '%');
            });
        });
    }

    public function propertyType($value)
    {
        return $this->where('p_property_type_id', $value);
    }

    public function usageType($value)
    {
        return $this->where('p_usage_type_id', $value);
    }

    public function state($value)
    {
        return $this->where('state', $value);
    }

    public function project($value)
    {
        return $this->where('d_project_id', $value);
    }
}
