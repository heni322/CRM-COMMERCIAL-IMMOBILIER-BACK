<?php

namespace App\ModelFilters;

use App\ModelFilters\Concerns\SearchesSchemaColumns;
use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class DClientFilter extends ModelFilter
{
    use SearchesSchemaColumns;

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
        $fillableColumns = $this->searchableColumns();

        return $query->where(function (Builder $query) use ($fillableColumns, $value) {
            foreach ($fillableColumns as $column) {
                $query->orWhere($column, 'LIKE', '%' . $value . '%');

            }
            $query->orWhereHas('clientCategory', function ($query) use ($value) {
                $query->where('entitled', 'LIKE', '%' . $value . '%');
            })->orWhereHas('clientType', function ($query) use ($value) {
                $query->where('entitled', 'LIKE', '%' . $value . '%');
            })->orWhereHas('commercial', function ($query) use ($value) {
                $query->where('name', 'LIKE', '%' . $value . '%');
            }); 
        });
    }

    public function clientCategory($value)
    {
        return $this->where('p_client_category_id', $value);
    }

    public function clientType($value)
    {
        return $this->where('p_client_type_id', $value);
    }

    public function state($value)
    {
        return $this->where('state', $value);
    }

    public function commercial($value)
    {
        return $this->where('commercial_id', $value);
    }

}
