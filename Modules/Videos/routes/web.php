<?php

use Illuminate\Support\Facades\Route;
use Modules\Videos\Http\Controllers\VideoController;

Route::middleware(['auth'])->group(function () {
    Route::resource('videos', VideoController::class)->names('videos');
});
