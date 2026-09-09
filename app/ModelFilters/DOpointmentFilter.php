<?php

namespace App\ModelFilters;

use App\ModelFilters\Concerns\SearchesSchemaColumns;
use EloquentFilter\ModelFilter;
use Exception;
use Illuminate\Database\Eloquent\Builder;

class DOpointmentFilter extends ModelFilter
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
        });
    }
    public function clientId(int $clientId)
    {
        return $this->where('d_client_id', $clientId);
    }
    public function documentId(int $documentId)
    {
        return $this->where('d_document_header_id', $documentId);
    }
    public function states($state)
    {
        return $this->whereIn('state', json_decode($state));
    }
}
