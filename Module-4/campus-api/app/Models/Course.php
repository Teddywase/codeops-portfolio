<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\Api\V1\CourseFactory> */
    use HasFactory;

    protected $fillable = [
        'department_id',
        'code',
        'title',
        'description',
        'credit_hours',
        'capacity',
        'status',
        'registration_starts_at',
        'registration_ends_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credit_hours' => 'integer',
            'capacity' => 'integer',
            'registration_starts_at' => 'immutable_datetime',
            'registration_ends_at' => 'immutable_datetime',
        ];
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            set: fn(string $value): string => strtoupper(trim($value)),
        );
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }


    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }


    public function lecturers(): BelongsToMany
    {
        return $this->belongsToMany(Lecturer::class, 'course_lecturer')
            ->withPivot('teaching_info')
            ->withTimestamps();
    }


    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'course_student')
            ->withPivot(['registered_at', 'status'])
            ->withTimestamps();
    }
}
