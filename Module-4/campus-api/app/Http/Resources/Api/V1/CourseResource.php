<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'credit_hours' => $this->credit_hours,
            'capacity' => $this->capacity,
            'status' => $this->status,
            'registration_starts_at' => $this->registration_starts_at?->toIso8601String(),
            'registration_ends_at' => $this->registration_ends_at?->toIso8601String(),
            'department' => DepartmentResource::make($this->whenLoaded('department')),
            'lecturers' => LecturerResource::collection($this->whenLoaded('lecturers')),
            'students_count' => $this->whenCounted('students'),
            'teaching_info' => $this->whenPivotLoaded('course_lecturer', fn() => $this->pivot->teaching_info),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
