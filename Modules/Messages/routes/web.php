<?php

use Illuminate\Support\Facades\Route;
use Modules\Messages\Http\Controllers\MessageController;
use Modules\Messages\Http\Controllers\SubjectController;

Route::middleware(['web', 'auth'])->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{message}', [MessageController::class, 'show'])->name('show');
    Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
});

Route::middleware(['web', 'auth'])->prefix('message-subjects')->name('subjects.')->group(function () {
    Route::get('/', [SubjectController::class, 'index'])->name('index');
    Route::get('/create', [SubjectController::class, 'create'])->name('create');
    Route::post('/', [SubjectController::class, 'store'])->name('store');
    Route::get('/{subject}/edit', [SubjectController::class, 'edit'])->name('edit');
    Route::put('/{subject}', [SubjectController::class, 'update'])->name('update');
    Route::delete('/{subject}', [SubjectController::class, 'destroy'])->name('destroy');
});

Route::middleware(['web'])->group(function () {
    Route::post('/contact-submit', [MessageController::class, 'store'])->name('contact.submit');
});
