<?php

namespace App\ModelFilters;

use App\ModelFilters\Concerns\SearchesSchemaColumns;
use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;

class UserFilter extends ModelFilter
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
                $query->orWhereRaw('LOWER(' . $column . ') LIKE ?', ['%' . strtolower($value) . '%']);
            }
            $query->orWhereHas('roles', function ($q) use ($value) {
                $q->whereRaw('LOWER(display_name) LIKE ?', ['%' . strtolower($value) . '%']);
            });
        });
    }

    public function role($roles)
    {
        $roles = explode(',', $roles);
        return $this->whereHas('roles', function ($q) use ($roles) {
            $q->whereIn('roles.name', $roles);
        });
    }
    /**
     * scope to remove logged in user from the list
     * @param boolean $value 
     */
    public function notMe($value)
    {
        if ($value == true) {
            return $this->where('id', '!=', auth()->id());
        }
    }
}
