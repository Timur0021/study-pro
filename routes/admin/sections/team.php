<?php

use App\Http\Controllers\Admin\Team\Admin\IndexController;
use Illuminate\Support\Facades\Route;


Route::prefix('team')
    ->name('team.')
    ->group(function () {
        Route::get('/', [IndexController::class, 'index'])->name('index');
    });
