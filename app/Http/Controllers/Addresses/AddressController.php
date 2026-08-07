<?php

namespace App\Http\Controllers\Addresses;

use App\Http\Controllers\Controller;
use App\Http\Requests\Addresses\StoreAddressRequest;
use App\Http\Requests\Addresses\UpdateAddressRequest;
use App\Models\Addresses\Address;
use App\Models\Demographics\Demographics;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Http\RedirectResponse;

class AddressController extends Controller
{
    public function store(StoreAddressRequest $request, Demographics $demographic): RedirectResponse
    {
        $address = $demographic->address()->create($request->validated());

        ActionLogger::log('address.created', $address);

        return back();
    }

    public function update(UpdateAddressRequest $request, Address $address): RedirectResponse
    {
        $address->update($request->validated());

        ActionLogger::log('address.updated', $address);

        return back();
    }
}
