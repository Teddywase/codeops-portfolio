<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexDishRequest extends FormRequest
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
            return [
            'area'      => ['nullable', 'string', 'max:255'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'fasting'   => ['nullable', 'boolean'], // Rejects 'invalid'
            'sort'      => ['nullable', 'string', 'in:id,-id,name,-name,price_in_santim,-price_in_santim,created_at,-created_at'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function filters(): array
    {
        return $this->validated();
    }
}
