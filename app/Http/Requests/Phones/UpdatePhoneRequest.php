<?php

namespace App\Http\Requests\Phones;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePhoneRequest extends FormRequest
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
            'country_code' => ['required', 'string', 'max:10'],
            'number' => ['required', 'string', 'max:50'],
            'type' => ['nullable', 'string', Rule::in(['mobile', 'home', 'work'])],
        ];
    }
}
