<?php

namespace App\Http\Controllers\Demographics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Demographics\StoreDemographicsRequest;
use App\Http\Requests\Demographics\UpdateDemographicsRequest;
use App\Models\Demographics\Demographics;
use Illuminate\Http\RedirectResponse;

class DemographicsController extends Controller
{
    public function store(StoreDemographicsRequest $request): RedirectResponse
    {
        Demographics::create($request->validated());

        return back();
    }

    public function update(UpdateDemographicsRequest $request, Demographics $demographic): RedirectResponse
    {
        $demographic->update($request->validated());

        return back();
    }
}
