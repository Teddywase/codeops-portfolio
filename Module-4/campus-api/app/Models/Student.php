<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'student_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'immutable_date',
        ];
    }

    protected function studentNumber(): Attribute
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

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when(
                array_key_exists('department_id', $filters) && $filters['department_id'] !== null,
                fn(Builder $q) => $q->where('department_id', $filters['department_id'])
            )->when(
                array_key_exists('student_number', $filters) && $filters['student_number'] !== null,
                fn(Builder $q) => $q->where('student_number', $filters['student_number'])
            )->when(
                !empty($filters['search']),
                function (Builder $q) use ($filters): void {
                    $term = '%' . addcslashes((string) $filters['search'], '%_\\') . '%';
                    $q->where(fn(Builder $sub) => $sub->where('first_name', 'LIKE', $term)->orWhere('last_name', 'LIKE', $term));
                }
            );
    }
}
