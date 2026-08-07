<?php

use App\Http\Controllers\ActionLogs\ActionLogController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\ProfileDetailsController;
use App\Http\Controllers\Settings\AppSettingController;
use App\Http\Controllers\Settings\UserSettingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileDetailsController::class, 'update'])->name('profile.update');

    Route::get('/settings', [UserSettingController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [UserSettingController::class, 'update'])->name('settings.update');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

Route::middleware(['auth', 'can:manage-settings'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/settings', [AppSettingController::class, 'index'])->name('settings.index');
        Route::get('/settings/create', [AppSettingController::class, 'create'])->name('settings.create');
        Route::post('/settings', [AppSettingController::class, 'store'])->name('settings.store');
        Route::get('/settings/{appSetting}/edit', [AppSettingController::class, 'edit'])->name('settings.edit');
        Route::patch('/settings/{appSetting}', [AppSettingController::class, 'update'])->name('settings.update');
        Route::delete('/settings/{appSetting}', [AppSettingController::class, 'destroy'])->name('settings.destroy');
    });

Route::middleware(['auth', 'can:view-action-logs'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/action-logs', [ActionLogController::class, 'index'])->name('action-logs.index');
    });
