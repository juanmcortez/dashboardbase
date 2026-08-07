<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Addresses\UpdateAddressRequest;
use App\Http\Requests\Demographics\UpdateDemographicsRequest;
use App\Http\Requests\Phones\UpdatePhoneRequest;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileDetailsController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $demographicsRules = (new UpdateDemographicsRequest)->rules();
        $addressRules = (new UpdateAddressRequest)->rules();
        $phoneRules = (new UpdatePhoneRequest)->rules();

        $validated = $request->validate(array_merge($demographicsRules, $addressRules, $phoneRules));

        $demographicsData = array_intersect_key($validated, $demographicsRules);
        $addressData = array_intersect_key($validated, $addressRules);
        $phoneData = array_intersect_key($validated, $phoneRules);

        if ($request->hasFile('avatar')) {
            $demographicsData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = $request->user();

        DB::transaction(function () use ($user, $demographicsData, $addressData, $phoneData): void {
            $demographics = $user->demographics()->firstOrCreate([]);

            $demographics->update($demographicsData);

            $demographics->address()->updateOrCreate([], $addressData);

            $phoneData['type'] ??= 'mobile';

            $demographics->phone()->updateOrCreate([], $phoneData);
        });

        $user->load('demographics');

        ActionLogger::log('profile.updated', $user->demographics ?? $user);

        return redirect()
            ->route('profile.edit')
            ->with('status', 'profile-details-updated');
    }
}
