<?php

use Modules\Locations\Http\Controllers\ProvinceController;
use Modules\Locations\Http\Controllers\DistrictController;
use Modules\Locations\Http\Controllers\MunicipalityController;
use Modules\Distributors\Http\Controllers\DistributorController;
use Modules\Books\Http\Controllers\BookController;
use Modules\Blogs\Http\Controllers\BlogController;
use Modules\Authors\Http\Controllers\AuthorController;
use Modules\Videos\Http\Controllers\VideoController;
use Modules\Homepage\Http\Controllers\HomepageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// ==========================================
// PUBLIC ROUTES (No Authentication Required)
// ==========================================
Route::prefix('api')->group(function () {
    // Books API
    Route::get('/books', [BookController::class, 'apiIndex']);
    Route::get('/books/{id}', [BookController::class, 'apiShow']);
    
    // Blogs API
    Route::get('/blogs', [BlogController::class, 'apiIndex']);
    Route::get('/blogs/{id}', [BlogController::class, 'apiShow']);
    
    // Authors API
    Route::get('/authors', [AuthorController::class, 'apiIndex']);
    Route::get('/authors/{id}', [AuthorController::class, 'apiShow']);
    
    // Videos API
    Route::get('/videos', [VideoController::class, 'apiIndex']);
    Route::get('/videos/{id}', [VideoController::class, 'apiShow']);
    
    // Distributors API
    Route::get('/distributors', [DistributorController::class, 'apiIndex']);
    
    // Location APIs
    Route::get('/provinces', [ProvinceController::class, 'apiIndex']);
    Route::get('/districts', [DistrictController::class, 'apiIndex']);
    Route::get('/districts/by-province/{provinceId}', [DistrictController::class, 'getByProvince']);
    Route::get('/municipalities', [MunicipalityController::class, 'apiIndex']);
    Route::get('/municipalities/by-district/{districtId}', [MunicipalityController::class, 'getByDistrict']);
    
    // Homepage APIs
    Route::get('/homepage', [HomepageController::class, 'getHomepageData']);
    Route::get('/testimonials', [HomepageController::class, 'getTestimonials']);
    Route::get('/partners', [HomepageController::class, 'getPartners']);
    Route::get('/impact-stats', [HomepageController::class, 'getImpactStats']);
    Route::get('/social-media', [HomepageController::class, 'getSocialMedia']);
});

// ==========================================
// PROTECTED / ADMIN ROUTES (Authentication Required)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::resource('blogs', BlogController::class);
    Route::get('/blogs/data', [BlogController::class, 'getData'])->name('blogs.data');

    Route::resource('books', BookController::class);

    Route::prefix('locations')->name('locations.')->group(function () {
        Route::resource('provinces', ProvinceController::class);
        Route::resource('districts', DistrictController::class);
        Route::resource('municipalities', MunicipalityController::class);
        Route::get('districts/by-province/{provinceId}', [DistrictController::class, 'getByProvince'])->name('districts.byProvince');
        Route::get('municipalities/by-district/{districtId}', [MunicipalityController::class, 'getByDistrict'])->name('municipalities.byDistrict');
    });

    Route::resource('distributors', DistributorController::class);
    Route::resource('authors', AuthorController::class);
    Route::get('/getauthorsdetails', [AuthorController::class, 'getAuthors'])->name('authors.get');
    Route::resource('videos', VideoController::class);
});


