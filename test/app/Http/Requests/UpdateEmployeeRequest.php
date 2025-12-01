<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:employees,email,' . $this->route('employee'),
            'salary' => 'sometimes|required|numeric',
            'phone' => 'sometimes|required|string',   // <-- ADD THIS
            'designation' => 'sometimes|required|string', // optional but recommended
            'salary' => 'sometimes|required|numeric',
        ];
    }
}
