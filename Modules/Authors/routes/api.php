<?php

use Illuminate\Support\Facades\Route;
use Modules\Authors\Http\Controllers\AuthorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API routes for frontend with rate limiting
Route::prefix('v1')->group(function () {
    Route::get('authors', [\Modules\Authors\Http\Controllers\Api\AuthorController::class, 'index'])->name('api.authors.index');
    Route::get('authors/{slug}', [\Modules\Authors\Http\Controllers\Api\AuthorController::class, 'show'])->name('api.authors.show');
});

// Protected API routes for admin
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route::apiResource('authors', AuthorController::class)->names('authors');
    Route::get('authors-list', [AuthorController::class, 'getAuthors'])->name('api.authors.list');
    
    // Cache management
    Route::post('authors/cache/clear', function() {
        \App\Services\CacheService::clearAuthorsCache();
        return response()->json(['success' => true, 'message' => 'Authors cache cleared successfully!']);
    })->name('api.authors.cache.clear');
});
