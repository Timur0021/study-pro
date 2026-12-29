<?php

use App\Http\Controllers\Admin\Team\Admin\CreateAdminController;
use App\Http\Controllers\Admin\Team\Admin\IndexController;
use App\Http\Controllers\Admin\Team\Admin\ShowAdminController;
use Illuminate\Support\Facades\Route;


Route::prefix('team')
    ->name('team.')
    ->group(function () {
        Route::get('/', [IndexController::class, 'index'])->name('index');
        Route::get('/create', [CreateAdminController::class, 'create'])->name('create');
        Route::get('/{team}', [ShowAdminController::class, 'show'])->name('show');
    });
