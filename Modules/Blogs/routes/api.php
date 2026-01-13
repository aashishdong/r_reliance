<?php

use Illuminate\Support\Facades\Route;
use Modules\Blogs\Http\Controllers\BlogController;

// Public API routes for frontend with rate limiting
Route::prefix('v1')->group(function () {
    Route::get('blogs', [\Modules\Blogs\Http\Controllers\Api\BlogController::class, 'index'])->name('api.blogs.index');
    Route::get('blogs/{slug}', [\Modules\Blogs\Http\Controllers\Api\BlogController::class, 'show'])->name('api.blogs.show');
});

// Protected API routes for admin
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route::apiResource('blogs', BlogController::class)->names('blogs');
    Route::get('authors-data', [BlogController::class, 'getData'])->name('api.blogs.authors');
    
    // Cache management
    Route::post('blogs/cache/clear', function() {
        \App\Services\CacheService::clearBlogsCache();
        return response()->json(['success' => true, 'message' => 'Blogs cache cleared successfully!']);
    })->name('api.blogs.cache.clear');
});
