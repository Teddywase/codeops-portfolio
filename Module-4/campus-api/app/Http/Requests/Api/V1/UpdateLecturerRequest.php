<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLecturerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $lecturer = $this->route('lecturer');
        return [
            'department_id' => 'required|exists:departments,id',
            'employee_number' => ['sometimes', 'required', Rule::unique('lecturers', 'employee_number')->ignore($lecturer)],
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'status' => 'required|in:active,inactive',
        ];
    }
}