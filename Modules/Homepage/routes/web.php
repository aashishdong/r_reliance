<?php

use Illuminate\Support\Facades\Route;
use Modules\Homepage\Http\Controllers\TestimonialController;
use Modules\Homepage\Http\Controllers\PartnerController;

use Modules\Homepage\Http\Controllers\ImpactStatController;
use Modules\Homepage\Http\Controllers\HeroSectionController;

Route::middleware(['auth'])->prefix('homepage')->name('homepage.')->group(function () {
    Route::resource('hero', HeroSectionController::class);
    
    Route::post('testimonials/reorder', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
    Route::resource('testimonials', TestimonialController::class);
    
    Route::resource('partners', PartnerController::class);

    Route::resource('impact-stats', ImpactStatController::class);
    Route::resource('forms', \Modules\Homepage\Http\Controllers\FormController::class); // /homepage/forms by default prefix, but user wants /forms. I should override layout or prefix?
    // Wait, the group prefix is 'homepage'. Currently route is 'homepage.forms.index' -> /homepage/forms. 
    // User requested http://localhost:8000/forms.
    // I should move it out of the group or change prefix.
});

// Separate route for /forms to match exact user request
Route::middleware(['auth'])->group(function () {
     Route::resource('forms', \Modules\Homepage\Http\Controllers\FormController::class);
});
