<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class DPropertyFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    public function search($value)
    {
        $query = $this;
        $fillableColumns = $query->getModel()->getFillable();

        return $query->where(function (Builder $query) use ($fillableColumns, $value) {
            foreach ($fillableColumns as $column) {
                $query->orWhere($column, 'LIKE', '%' . $value . '%');
            }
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
