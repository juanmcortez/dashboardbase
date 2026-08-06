<?php

namespace App\Http\Requests\Demographics;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDemographicsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'birthdate' => ['required', 'date'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'social_security' => ['nullable', 'string'],
            'gender' => ['nullable', 'string', 'max:50'],
            'education_level' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
