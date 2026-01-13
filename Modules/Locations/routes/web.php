<?php

use Illuminate\Support\Facades\Route;
use Modules\Locations\Http\Controllers\ProvinceController;
use Modules\Locations\Http\Controllers\DistrictController;
use Modules\Locations\Http\Controllers\MunicipalityController;

Route::middleware(['auth'])->prefix('locations')->name('locations.')->group(function () {
    // Route::resource('provinces', ProvinceController::class)->names('provinces');
    // Route::resource('districts', DistrictController::class)->names('districts');
    // Route::resource('municipalities', MunicipalityController::class)->names('municipalities');
});
