<?php

namespace App\Http\Controllers\Demographics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Demographics\StoreDemographicsRequest;
use App\Http\Requests\Demographics\UpdateDemographicsRequest;
use App\Models\Demographics\Demographics;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Http\RedirectResponse;

class DemographicsController extends Controller
{
    public function store(StoreDemographicsRequest $request): RedirectResponse
    {
        $demographics = Demographics::create($request->validated());

        ActionLogger::log('demographics.created', $demographics);

        return back();
    }

    public function update(UpdateDemographicsRequest $request, Demographics $demographic): RedirectResponse
    {
        $demographic->update($request->validated());

        ActionLogger::log('demographics.updated', $demographic);

        return back();
    }
}
