<?php

use Illuminate\Support\Facades\Route;
use Modules\Authors\Http\Controllers\AuthorController;

Route::middleware(['auth'])->group(function () {
    Route::resource('authors', AuthorController::class)->names('authors');
});
