<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    protected $fillable = ['name', 'restaurant_id', 'price_in_santim', 'is_fasting'];

    protected $casts = [
        'is_fasting' => 'boolean',
        'price_in_santim' => 'integer',
    ];

    /**
     * Filter by Restaurant's Area.
     */
    public function scopeInArea(Builder $query, string $area): void
    {
        $query->whereHas('restaurant', function (Builder $q) use ($area) {
            $q->where('area', $area);
        });
    }

    /**
     * Filter by Maximum Price.
     */
    public function scopeMaxPrice(Builder $query, int $santim): void
    {
        $query->where('price_in_santim', '<=', $santim);
    }

    /**
     * Filter for Fasting dishes only.
     */
    public function scopeFastingOnly(Builder $query): void
    {
        $query->where('is_fasting', true);
    }

    /**
     * Combined Filter Scope.
     * Accepts an array of filters and applies the relevant scopes.
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        if (!empty($filters['area'])) {
            $query->inArea($filters['area']);
        }

        if (isset($filters['max_price'])) {
            $query->maxPrice((int) $filters['max_price']);
        }

        if (!empty($filters['fasting'])) {
            $query->fastingOnly();
        }

        // Handle sorting
        $sort = $filters['sort'] ?? 'id';
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        // Only allow sorting by specific columns to prevent SQL injection
        if (in_array($column, ['id', 'name', 'price_in_santim', 'created_at'])) {
            $query->orderBy($column, $direction);
        } else {
            $query->orderBy('id', 'desc'); // Default
        }
    }
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
