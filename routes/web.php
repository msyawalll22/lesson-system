<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\PrincipalController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC ROUTES (No Login Needed) ---
Route::get('/', function () {
    return view('welcome');
});

// Teacher side: Open to everyone
Route::get('/lesson-plan', [LessonPlanController::class, 'create'])->name('plan.create');
Route::post('/lesson-plan', [LessonPlanController::class, 'store'])->name('plan.store');

// --- PROTECTED ROUTES (Principal Only) ---
Route::middleware('auth')->group(function () {
    
    // Principal Dashboard & Review logic
    Route::prefix('principal')->group(function () {
        
        /**
         * We give this route TWO names.
         * 1. 'dashboard' - keeps Laravel Breeze happy.
         * 2. 'principal.dashboard' - allows your existing controllers to work.
         */
        Route::get('/dashboard', [PrincipalController::class, 'index'])
            ->name('dashboard');

        // This allows you to use route('principal.dashboard') in your code
        Route::get('/dashboard-alias', [PrincipalController::class, 'index'])
            ->name('principal.dashboard');
        
        Route::get('/review/{id}', [PrincipalController::class, 'review'])->name('principal.review');
        Route::post('/review/{id}/status', [PrincipalController::class, 'updateStatus'])->name('principal.status');
    });

    // Profile management for the Principal
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';