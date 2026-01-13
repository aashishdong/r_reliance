<?php

use Illuminate\Support\Facades\Route;
use Modules\Books\Http\Controllers\BookController;

// Public API routes for frontend with rate limiting
// Route::middleware(['api.rate.limit:60'])->prefix('v1')->group(function () {
Route::prefix('v1')->group(function () {

    Route::get('books', [\Modules\Books\Http\Controllers\Api\BookController::class, 'index'])->name('api.books.index');
    Route::get('books/{slug}', [\Modules\Books\Http\Controllers\Api\BookController::class, 'show'])->name('api.books.show');
    Route::get('books/filter', [\Modules\Books\Http\Controllers\Api\BookController::class, 'filter'])->name('api.books.filter');
});

// Protected API routes for admin
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route::apiResource('books', BookController::class)->names('books');
    
    // Cache management
    Route::post('books/cache/clear', function() {
        \App\Services\CacheService::clearBooksCache();
        return response()->json(['success' => true, 'message' => 'Books cache cleared successfully!']);
    })->name('api.books.cache.clear');
});
