<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'area', 'phone', 'opening_hours', 'is_accepting_orders'];
    protected function casts(): array
    {
        return [
            'name' => 'string',
            'area' => 'string',
            'phone' => 'string',
            'opening_hours' => 'string',
            'is_accepting_orders' => 'boolean',
        ];
    }

    public function scopeSearch(Builder $query, string $searchTerm): Builder
    {
        return $query->where('name', 'like', '%' . $searchTerm . '%');
    }
    public function scopeFilterArea(Builder $query, string $area): Builder
    {
        return $query->where('area', $area);
    }

    public function scopeSortBy(Builder $query, string $sortField = 'name'): Builder
    {
        // Only allow sorting by specific columns for security
        $allowedSorts = ['name', 'area', 'created_at'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'name';
        }

        return $query->orderBy($sortField, 'asc');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function dishes()
    {
        return $this->hasMany(Dish::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

}