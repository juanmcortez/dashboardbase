<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load([
            'demographics.address',
            'demographics.phone',
        ]);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }
}
