<?php

use App\Http\Controllers\Admin\Auth\LogoutController;
use App\Http\Controllers\Admin\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('index');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
