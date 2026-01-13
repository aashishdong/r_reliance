<?php

use Illuminate\Support\Facades\Route;
use Modules\Distributors\Http\Controllers\DistributorController;

Route::middleware(['auth'])->group(function () {
    Route::get('distributor/get-municipalities', [DistributorController::class, 'getMunicipalities'])->name('distributors.get-municipalities');
    // Route::resource('distributors', DistributorController::class)->names('distributors');
    
    Route::resource('distributors', DistributorController::class)->names('distributors');
    Route::get('distributor/get-districts', [DistributorController::class, 'getDistricts'])->name('distributors.get-districts');

});
