<?php

namespace App\Http\Controllers\Phones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Phones\StorePhoneRequest;
use App\Http\Requests\Phones\UpdatePhoneRequest;
use App\Models\Demographics\Demographics;
use App\Models\Phones\Phone;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Http\RedirectResponse;

class PhoneController extends Controller
{
    public function store(StorePhoneRequest $request, Demographics $demographic): RedirectResponse
    {
        $phone = $demographic->phone()->create($request->validated());

        ActionLogger::log('phone.created', $phone);

        return back();
    }

    public function update(UpdatePhoneRequest $request, Phone $phone): RedirectResponse
    {
        $phone->update($request->validated());

        ActionLogger::log('phone.updated', $phone);

        return back();
    }
}
