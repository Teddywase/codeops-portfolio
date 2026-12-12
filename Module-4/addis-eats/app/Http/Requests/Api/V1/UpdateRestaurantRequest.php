<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRestaurantRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'area' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'opening_hours' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $mergeData = [];

        if ($this->has('name') && is_string($this->name)) {
            $mergeData['name'] = trim($this->name);
        }

        if ($this->has('price_in_santim') && is_numeric($this->price_in_santim)) {
            $mergeData['price_in_santim'] = (int) $this->price_in_santim;
        }

        if ($this->has('is_fasting')) {
            $mergeData['is_fasting'] = filter_var($this->is_fasting, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
        }

        $this->merge($mergeData);
    }
}
