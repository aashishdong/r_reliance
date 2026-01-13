<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;
use Modules\Settings\Http\Controllers\RegionCategoryController;
use Modules\Settings\Http\Controllers\AboutUsController;
use Modules\Settings\Http\Controllers\GlobalSettingsController;
use Modules\Settings\Http\Controllers\SocialMediaController;

Route::middleware(['auth'])->group(function () {
    // Company Profile Settings
    Route::get('/settings/company-profile', [GlobalSettingsController::class, 'edit'])->name('global-settings.edit');
    Route::put('/settings/company-profile', [GlobalSettingsController::class, 'update'])->name('global-settings.update');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'store'])->name('settings.store'); // Assuming store handles updates
    Route::get('/about-us', [AboutUsController::class, 'edit'])->name('about-us.edit');
    Route::put('/about-us', [AboutUsController::class, 'update'])->name('about-us.update');

    // Social Media
    Route::resource('settings/social-media', SocialMediaController::class)->names('settings.social-media');
});
