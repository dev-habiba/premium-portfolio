<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\CoreController;
use Modules\Core\Http\Controllers\DashboardController;
use Modules\Core\Http\Controllers\SettingController;
use Modules\Core\Http\Controllers\MenuController;
use Modules\Core\Http\Controllers\MediaCategoryController;
use Modules\Core\Http\Controllers\MediaController;

// Route::resource('cores', CoreController::class)->names('core');

Route::middleware(['auth', 'core.inertia'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('settings', SettingController::class);

    Route::resource('menus', MenuController::class);

    Route::resource('media_category', MediaCategoryController::class);

    Route::resource('media', MediaController::class);
    
});
