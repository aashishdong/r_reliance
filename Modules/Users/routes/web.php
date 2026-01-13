<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

Route::middleware(['auth'])->group(function () {
    Route::resource('users', UsersController::class)->names('users');
    Route::resource('roles', Modules\Users\Http\Controllers\RoleController::class)->names('users.roles');
});
