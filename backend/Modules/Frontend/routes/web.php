<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\FrontendController;
use Modules\Frontend\Http\Controllers\PageController;
use Modules\Frontend\Http\Controllers\BlogCategoryController;
use Modules\Frontend\Http\Controllers\TagController;
use Modules\Frontend\Http\Controllers\BlogPostController;

// Route::resource('frontends', FrontendController::class)->names('frontend');

Route::middleware(['auth', 'core.inertia'])->group(function () {

    Route::resource('pages', PageController::class);

    Route::resource('blog_categories', BlogCategoryController::class);

    Route::resource('tags', TagController::class);

    Route::resource('blog_posts', BlogPostController::class);
    
});