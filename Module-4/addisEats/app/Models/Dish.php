<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Dish extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'restaurant_id', 'price_in_santim', 'is_fasting', 'area'];
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    protected function casts(): array
    {
        return [
            'restaurant_id' => 'integer',
            'price_in_santim' => 'integer',
            'is_fasting' => 'boolean',
        ];
    }

    public function scopeFasting(Builder $query, bool $isFasting): Builder
    {
        return $query->where('is_fasting', $isFasting);
    }

    /**
     * Scope a query to filter by area.
     */
    public function scopeInArea(Builder $query, string $area): Builder
    {
        return $query->where('area', $area);
    }
    /**
     * Scope a query to filter by maximum price.
     */
    public function scopeMaxPrice(Builder $query, int $maxPrice): Builder
    {
        return $query->where('price_in_santim', '<=', $maxPrice);
    }
}
