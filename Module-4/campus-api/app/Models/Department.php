<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];


    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function lecturers(): HasMany
    {
        return $this->hasMany(Lecturer::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
    
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn(string $value): string => strtoupper($value),
            set: fn(string $value): string => strtoupper(trim($value)),
        );
    }


    /**
     * @param array{is_active?: bool|string|null, search?: string|null} $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when(
                array_key_exists('is_active', $filters) && $filters['is_active'] !== null,
                fn(Builder $q) => $q->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN))
            )->when(
                !empty($filters['search']),
                function (Builder $q) use ($filters): void {
                    $term = '%' . addcslashes((string) $filters['search'], '%_\\') . '%';
                    $q->where(fn(Builder $sub) => $sub->where('code', 'LIKE', $term)->orWhere('name', 'LIKE', $term));
                }
            );
    }
}
