<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\CourseUserController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    
    ->group(function () {
        Route::get('/classes', [ClassController::class, 'index'])
            ->name('classes.index');

        Route::post('/classes', [ClassController::class, 'store'])
            ->name('classes.store');
            
        Route::get('/classes/{courseId}/modules', [ModuleController::class, 'index'])
            ->name('classes.modules.index');

        Route::post('/classes/{courseId}/modules', [ModuleController::class, 'store'])
            ->name('classes.modules.store');

        Route::put('/classes/{courseId}/modules/{moduleId}',[ModuleController::class, 'update'])
            ->name('classes.modules.update');

        Route::delete('/classes/{courseId}/modules/{moduleId}',[ModuleController::class, 'destroy'])
            ->name('classes.modules.destroy');

        Route::get('/classes/{courseId}/modules/manage', [ModuleController::class, 'manage'])
            ->name('classes.modules.manage');

        Route::get('/classes/{courseId}/users', [CourseUserController::class, 'index'])
            ->name('classes.users.index');

        Route::post('/classes/{courseId}/users', [CourseUserController::class, 'store'])
            ->name('classes.users.store');

        Route::delete('/classes/{courseId}/users/{userId}', [CourseUserController::class, 'destroy'])
            ->name('classes.users.destroy');
    });

require __DIR__.'/auth.php';