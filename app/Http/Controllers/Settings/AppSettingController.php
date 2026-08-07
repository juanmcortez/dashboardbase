<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreAppSettingRequest;
use App\Http\Requests\Settings\UpdateAppSettingRequest;
use App\Models\Settings\AppSetting;
use App\Services\ActionLogs\ActionLogger;
use App\Services\Settings\SettingsResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppSettingController extends Controller
{
    public function index(): View
    {
        $settings = AppSetting::query()->orderBy('key')->get();

        return view('settings.admin.index', [
            'settings' => $settings,
        ]);
    }

    public function create(): View
    {
        return view('settings.admin.create');
    }

    public function store(StoreAppSettingRequest $request, SettingsResolver $resolver): RedirectResponse
    {
        $data = $request->validated();
        $data['value'] = $resolver->serializeValue($data['value'] ?? null, $data['type']);
        $data['is_overridable'] = $request->boolean('is_overridable', true);

        $setting = AppSetting::create($data);

        ActionLogger::log('app_setting.created', $setting);

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'app-setting-created');
    }

    public function edit(AppSetting $appSetting): View
    {
        return view('settings.admin.edit', [
            'setting' => $appSetting,
        ]);
    }

    public function update(UpdateAppSettingRequest $request, AppSetting $appSetting, SettingsResolver $resolver): RedirectResponse
    {
        $data = $request->validated();
        $data['value'] = $resolver->serializeValue($data['value'] ?? null, $data['type']);
        $data['is_overridable'] = $request->boolean('is_overridable', false);

        $appSetting->update($data);

        ActionLogger::log('app_setting.updated', $appSetting);

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'app-setting-updated');
    }

    public function destroy(AppSetting $appSetting): RedirectResponse
    {
        ActionLogger::log('app_setting.deleted', $appSetting, [
            'key' => $appSetting->key,
        ]);

        $appSetting->delete();

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'app-setting-deleted');
    }
}
