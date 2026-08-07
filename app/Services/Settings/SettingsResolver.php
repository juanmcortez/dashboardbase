<?php

namespace App\Services\Settings;

use App\Models\Settings\AppSetting;
use App\Models\Settings\UserSetting;

class SettingsResolver
{
    public function get(string $key, ?int $userId = null): mixed
    {
        $appSetting = AppSetting::query()->where('key', $key)->first();

        if ($userId && $appSetting?->is_overridable) {
            $userValue = UserSetting::query()
                ->where('user_id', $userId)
                ->where('key', $key)
                ->first();

            if ($userValue) {
                return $this->castValue($userValue->value, $appSetting->type);
            }
        }

        if (! $appSetting) {
            return null;
        }

        return $this->castValue($appSetting->value, $appSetting->type);
    }

    public function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            'int' => (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    public function serializeValue(mixed $value, string $type): ?string
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'bool' => $value ? '1' : '0',
            'json' => is_string($value) ? $value : json_encode($value),
            default => (string) $value,
        };
    }
}
