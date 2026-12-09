<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge(['code' => strtoupper(trim((string) $this->input('code')))]);
        } // Enforce authenticated department ownership server-side when user belongs to a department
        if ($this->user()?->department_id !== null) {
            $this->merge(['department_id' => $this->user()->department_id]);
        }
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $departmentId = (int) $this->input('department_id');

        return [
            'department_id' => ['required', 'bail', 'integer', Rule::exists('departments', 'id')],
            'code' => [
                'required',
                'string',
                'min:3',
                'max:20',
                Rule::unique('courses', 'code')->where(fn($q) => $q->where('department_id', $departmentId)),
            ],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
            'credit_hours' => ['required', 'integer', 'between:1,12'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['sometimes', Rule::in(['active', 'archived'])],
            'registration_starts_at' => ['nullable', 'date'],
            'registration_ends_at' => ['nullable', 'date', 'after:registration_starts_at'],
        ];
    }
}
