<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\FrontendController;

Route::resource('frontends', FrontendController::class)->names('frontend');
