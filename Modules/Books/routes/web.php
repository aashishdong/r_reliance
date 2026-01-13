<?php

use Illuminate\Support\Facades\Route;
use Modules\Books\Http\Controllers\BookController;

Route::middleware(['auth'])->group(function () {
    Route::resource('books', BookController::class)->names('books');
});
