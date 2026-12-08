<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lecturer extends Model
{
    /** @use HasFactory<\Database\Factories\LecturerFactory> */
    use HasFactory;


    protected $fillable = [
        'user_id',
        'department_id',
        'employee_number',
        'first_name',
        'last_name',
        'status',
    ];


    protected function employeeNumber(): Attribute
    {
        return Attribute::make(
            set: fn(string $value): string => strtoupper(trim($value)),
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_lecturer')
            ->withPivot('teaching_info')
            ->withTimestamps();
    }


    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when(
                array_key_exists('department_id', $filters) && $filters['department_id'] !== null,
                fn(Builder $q) => $q->where('department_id', $filters['department_id'])
            )->when(
                array_key_exists('employee_number', $filters) && $filters['employee_number'] !== null,
                fn(Builder $q) => $q->where('employee_number', $filters['employee_number'])
            )->when(
                ! empty($filters['search']),
                function (Builder $q) use ($filters): void {
                    $term = '%' . addcslashes((string) $filters['search'], '%_\\') . '%';
                    $q->where(fn(Builder $sub) => $sub->where('first_name', 'LIKE', $term)->orWhere('last_name', 'LIKE', $term));
                }
            );
    }
}