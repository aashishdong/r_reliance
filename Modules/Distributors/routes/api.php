<?php

use Illuminate\Support\Facades\Route;
use Modules\Distributors\Http\Controllers\Api\DistributorController;

// Public API routes for frontend
// Route::middleware(['api'])->prefix('v1')->group(function () {
//     Route::get('distributors', [\Modules\Distributors\Http\Controllers\Api\DistributorController::class, 'index'])->name('api.distributors.index');
// });

Route::prefix('v1')->group(function () {
// Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {

    Route::apiResource('distributors', DistributorController::class)->names('distributors');

    Route::get('distributors/{id}', [\Modules\Distributors\Http\Controllers\Api\DistributorController::class, 'show'])->name('api.distributors.show');

});
