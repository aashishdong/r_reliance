<?php

use Illuminate\Support\Facades\Route;
use Modules\Blogs\Http\Controllers\BlogController;

Route::middleware(['auth'])->group(function () {
    Route::resource('blogs', BlogController::class)->names('blogs');
});
