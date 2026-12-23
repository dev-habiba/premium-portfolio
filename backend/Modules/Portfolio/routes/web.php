<?php

use Illuminate\Support\Facades\Route;
use Modules\Portfolio\Http\Controllers\PortfolioController;
use Modules\Portfolio\Http\Controllers\ProjectCategoryController;
use Modules\Portfolio\Http\Controllers\SkillController;
use Modules\Portfolio\Http\Controllers\ProjectController;
use Modules\Portfolio\Http\Controllers\ExperienceController;
use Modules\Portfolio\Http\Controllers\EducationController;
use Modules\Portfolio\Http\Controllers\ServiceController;
use Modules\Portfolio\Http\Controllers\TestimonialController;
use Modules\Portfolio\Http\Controllers\AchievementController;

// Route::resource('portfolios', PortfolioController::class)->names('portfolio');

Route::middleware(['auth', 'core.inertia'])->group(function () {

    Route::resource('project_categories', ProjectCategoryController::class);
    
    Route::resource('skills', SkillController::class);

    Route::resource('projects', ProjectController::class);

    Route::resource('experiences', ExperienceController::class);

    Route::resource('educations', EducationController::class);

    Route::resource('services', ServiceController::class);

    Route::resource('testimonials', TestimonialController::class);

    Route::resource('achievements', AchievementController::class);
    
});