<?php

namespace App\ModelFilters;

use App\ModelFilters\Concerns\SearchesSchemaColumns;
use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class DDocumentHeaderFilter extends ModelFilter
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

    public function client($value)
    {
        return $this->where('d_client_id', $value);
    }

    public function nature($value)
    {
        return $this->where('nature', $value);
    }

    public function commercial($value)
    {
        return $this->where('commercial_id', $value);
    }

    /**
     * FIX: Filter documents by property.
     *
     * The frontend sends ?property={propertyId} when viewing a property's detail
     * page (via OfferDataTable → useGetOffers → GET documents?property=X).
     * Without this method the EloquentFilter silently ignores the param and returns
     * ALL documents across every property, which is the bug reported.
     *
     * We join through d_document_lines (the pivot that links a commercial document
     * to the properties it covers) on d_property_id, matching the same logic used
     * by DDocumentHeaderService::propertyDocument().
     */
    public function property($value)
    {
        return $this->whereHas('documentLines', function (Builder $query) use ($value) {
            $query->where('d_property_id', $value);
        });
    }

    public function collaborator($value)
    {
        return $this->where('commercial_id', $value);
    }
}
