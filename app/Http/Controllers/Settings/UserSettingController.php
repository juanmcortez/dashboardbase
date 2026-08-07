<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdateUserSettingsRequest;
use App\Models\Settings\AppSetting;
use App\Models\Settings\UserSetting;
use App\Services\ActionLogs\ActionLogger;
use App\Services\Settings\SettingsResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserSettingController extends Controller
{
    public function edit(SettingsResolver $resolver): View
    {
        $user = request()->user();

        $overridableSettings = AppSetting::query()
            ->where('is_overridable', true)
            ->orderBy('key')
            ->get()
            ->map(fn (AppSetting $setting) => [
                'key' => $setting->key,
                'description' => $setting->description,
                'type' => $setting->type,
                'app_value' => $resolver->castValue($setting->value, $setting->type),
                'current_value' => $resolver->get($setting->key, $user->id),
            ]);

        return view('settings.user.edit', [
            'settings' => $overridableSettings,
        ]);
    }

    public function update(UpdateUserSettingsRequest $request, SettingsResolver $resolver): RedirectResponse
    {
        $user = $request->user();
        $settings = $request->validated('settings', []);
        $changedKeys = [];

        DB::transaction(function () use ($user, $settings, $resolver, &$changedKeys): void {
            foreach ($settings as $key => $value) {
                $appSetting = AppSetting::query()
                    ->where('key', $key)
                    ->where('is_overridable', true)
                    ->first();

                if (! $appSetting) {
                    continue;
                }

                $serializedValue = $resolver->serializeValue($value, $appSetting->type);

                if ($serializedValue === $appSetting->value) {
                    $deleted = UserSetting::query()
                        ->where('user_id', $user->id)
                        ->where('key', $key)
                        ->delete();

                    if ($deleted) {
                        $changedKeys[] = $key;
                    }

                    continue;
                }

                UserSetting::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'key' => $key,
                    ],
                    [
                        'value' => $serializedValue,
                    ],
                );

                $changedKeys[] = $key;
            }
        });

        if ($changedKeys !== []) {
            ActionLogger::log('user_settings.updated', $user, [
                'keys' => $changedKeys,
            ]);
        }

        return redirect()
            ->route('settings.edit')
            ->with('status', 'user-settings-updated');
    }
}
