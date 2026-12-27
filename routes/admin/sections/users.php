<?php

use App\Http\Controllers\Admin\Users\IndexController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')
    ->name('users.')
    ->group(function () {
        Route::get('/', [IndexController::class, 'index'])->name('index');
    });
