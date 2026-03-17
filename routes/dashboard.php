<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ExperiecnecController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\SkillsController;
use App\Http\Controllers\Dashboard\LanguageController;
use App\Http\Controllers\Dashboard\ProjectsController;
use Illuminate\Support\Facades\Route;


Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('experiences', ExperiecnecController::class);

    Route::resource('education', EducationController::class);

    Route::resource('skills', SkillsController::class);

    Route::resource('languages', LanguageController::class);

    Route::resource('projects', ProjectsController::class);



    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages');
    Route::get('/messages/{messages}', [DashboardController::class, 'messages_show'])->name('messages.show');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [DashboardController::class, 'settings_save']);
});
