<?php

use Illuminate\Support\Facades\Route;
use Modules\Authentication\Http\Controllers\AuthenticationController;


// Route::resource('authentications', AuthenticationController::class)->names('authentication');

// Admin Login
Route::get('/', [AuthenticationController::class, 'index'])->middleware('auth.inertia')->name('login.page');
Route::post('/login', [AuthenticationController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');