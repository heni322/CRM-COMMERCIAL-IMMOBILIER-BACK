<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class DDocumentFilter extends ModelFilter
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

    /**
     * FIX #14: The DDocument endpoint previously returned every uploaded file from
     * every model (properties, projects, clients) to any authenticated caller.
     * Adding a documentableType filter lets callers scope results by owning model.
     */
    public function documentableType($value)
    {
        return $this->where('documentable_type', $value);
    }

    public function documentableId($value)
    {
        return $this->where('documentable_id', $value);
    }
}
