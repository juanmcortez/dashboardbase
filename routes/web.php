<?php

use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\ProfileDetailsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileDetailsController::class, 'update'])->name('profile.update');
});
