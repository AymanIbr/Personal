<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(FrontController::class)
    ->name('front.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/resume', 'resume')->name('resume');
        Route::get('/projects', 'projects')->name('projects');
        Route::get('/contact', 'contact')->name('contact');
        Route::post('/contact', 'contact_mail');
    });



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



//php artisan stub:publish
// A better Extension use and install in any project
// laravel debag par
