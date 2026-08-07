<?php

namespace App\Http\Requests\Settings;

use App\Models\Settings\AppSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateUserSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $settings = $this->input('settings', []);

            if (! is_array($settings)) {
                return;
            }

            $overridableKeys = AppSetting::query()
                ->where('is_overridable', true)
                ->pluck('key')
                ->all();

            foreach (array_keys($settings) as $key) {
                if (! in_array($key, $overridableKeys, true)) {
                    $validator->errors()->add("settings.{$key}", __('This setting cannot be overridden.'));
                }
            }
        });
    }
}
