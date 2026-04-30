<?php

use Illuminate\Support\Facades\Route;
use Plugins\Analytics\Http\Controllers\Admin\SettingsController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/analytics', [SettingsController::class, 'index'])->name('analytics.settings');
    Route::post('/analytics', [SettingsController::class, 'update'])->name('analytics.settings.update');
});
