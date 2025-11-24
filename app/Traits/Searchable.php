<?php

namespace App\Traits;

trait Searchable
{
    public function scopeSearch($query, string $searchTerm, array $searchableColumns)
    {
        return $query->where(function ($q) use ($searchTerm, $searchableColumns) {
            foreach ($searchableColumns as $column) {
                $q->orWhere($column, 'like', '%' . $searchTerm . '%');
            }
        });
    }

    public function scopeFilter($query, array $filters)
    {
        foreach ($filters as $column => $value) {
            if ($value !== null) {
                $query->where($column, $value);
            }
        }

        return $query;
    }

    public function scopeSort($query, string $sortBy = 'created_at', string $direction = 'desc')
    {
        return $query->orderBy($sortBy, $direction);
    }
}
