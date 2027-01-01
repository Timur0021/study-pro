<?php

use App\Http\Controllers\Admin\Team\Admin\CreateAdminController;
use App\Http\Controllers\Admin\Team\Admin\IndexController;
use App\Http\Controllers\Admin\Team\Admin\ShowAdminController;
use App\Http\Controllers\Admin\Team\Admin\StoreAdminController;
use Illuminate\Support\Facades\Route;


Route::prefix('team')
    ->name('team.')
    ->group(function () {
        Route::get('/', [IndexController::class, 'index'])->name('index');
        Route::get('/create', [CreateAdminController::class, 'create'])->name('create');
        Route::post('/', [StoreAdminController::class, 'store'])->name('store');

        Route::get('/{team}', [ShowAdminController::class, 'show'])->name('show');
    });
