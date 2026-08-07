<?php

namespace App\Http\Requests\Settings;

use App\Models\Settings\AppSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-settings') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var AppSetting $appSetting */
        $appSetting = $this->route('appSetting');

        return [
            'key' => ['required', 'string', 'max:255', Rule::unique(AppSetting::class)->ignore($appSetting)],
            'value' => ['nullable'],
            'type' => ['required', 'string', Rule::in(['string', 'bool', 'int', 'json'])],
            'is_overridable' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
