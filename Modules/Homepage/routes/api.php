<?php

use Illuminate\Support\Facades\Route;
use Modules\Homepage\Http\Controllers\TestimonialController;
use Modules\Homepage\Http\Controllers\PartnerController;
use Modules\Homepage\Http\Controllers\SocialMediaController;
use Modules\Homepage\Http\Controllers\ImpactStatController;

// Public API routes for frontend
Route::prefix('api/homepage')->group(function () {
    Route::get('testimonials', [\Modules\Homepage\Http\Controllers\Api\TestimonialController::class, 'index']);
    Route::get('testimonials/{id}', [\Modules\Homepage\Http\Controllers\Api\TestimonialController::class, 'show']);
    
    Route::get('partners', [\Modules\Homepage\Http\Controllers\Api\PartnerController::class, 'index']);
    Route::get('partners/{id}', [\Modules\Homepage\Http\Controllers\Api\PartnerController::class, 'show']);
    
    Route::get('social-media', [\Modules\Homepage\Http\Controllers\Api\SocialMediaController::class, 'index']);
    
    Route::get('impact-stats', [\Modules\Homepage\Http\Controllers\Api\ImpactStatController::class, 'index']);
});
