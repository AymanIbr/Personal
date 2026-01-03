<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\LanguageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;




Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('experiences', ExperienceController::class);
    Route::resource('educations', EducationController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('languages', LanguageController::class);
    Route::resource('projects', ProjectController::class);
    // messages
    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages');
    Route::get('/messages/{message}', [DashboardController::class, 'showMessage'])->name('show.message');
    Route::delete('/messages/{message}', [DashboardController::class, 'deleteMessage'])->name('delete.message');
    // settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [DashboardController::class, 'settings_save']);
});
