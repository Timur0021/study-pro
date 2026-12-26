<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/sections/auth.php';

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        require __DIR__ . '/sections/dashboard.php';
        require __DIR__ . '/sections/team.php';
    });
