<?php

use App\Http\Controllers\Admin\Team\Roles\IndexController;
use App\Http\Controllers\Admin\Team\Roles\CreateRoleController;
use App\Http\Controllers\Admin\Team\Roles\StoreRoleController;
use App\Http\Controllers\Admin\Team\Roles\EditRoleController;
use App\Http\Controllers\Admin\Team\Roles\UpdateRoleController;
use App\Http\Controllers\Admin\Team\Roles\DeleteRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')
    ->name('roles.')
    ->group(function () {
        Route::get('/', [IndexController::class, 'index'])->name('index');
        Route::get('/create', [CreateRoleController::class, 'create'])->name('create');
        Route::post('/', [StoreRoleController::class, 'store'])->name('store');

        Route::get('/{role}/edit', [EditRoleController::class, 'edit'])->name('edit');
        Route::patch('/{role}', [UpdateRoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [DeleteRoleController::class, 'delete'])->name('delete');
    });
