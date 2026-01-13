<?php

use Illuminate\Support\Facades\Route;
use Modules\Videos\Http\Controllers\VideoController;

// Public API routes for frontend with rate limiting
Route::prefix('v1')->group(function () {
    Route::get('videos', [\Modules\Videos\Http\Controllers\Api\VideoController::class, 'index'])->name('api.videos.index');
    Route::get('videos/{slug}', [\Modules\Videos\Http\Controllers\Api\VideoController::class, 'show'])->name('api.videos.show');
});

// Protected API routes for admin
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route::apiResource('videos', VideoController::class)->names('videos');
    
    // Cache management
    Route::post('videos/cache/clear', function() {
        \App\Services\CacheService::clearVideosCache();
        return response()->json(['success' => true, 'message' => 'Videos cache cleared successfully!']);
    })->name('api.videos.cache.clear');
});
