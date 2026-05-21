<?php

namespace App\ModelFilters;

use App\Models\PNature;
use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class PNatureFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];



    public function contrat($value)
    {
        if($value == 0)
        {
            return $this->whereIn('nature', [0,1]);
        }
    }

    public function nature($value)
    {
            return $this->where('nature', '>', $value);
    }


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
}
