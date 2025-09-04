<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\TutorialStepController;
use App\Http\Controllers\StepProgressController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All routes here are stateless and should return JSON responses.
| Consider adding sanctum or passport for auth.
|--------------------------------------------------------------------------
*/

// Tutorials (index + show)
Route::get('/tutorials', [TutorialController::class, 'index'])->name('api.tutorials.index');
Route::get('/tutorials/{tutorial:slug}', [TutorialController::class, 'show'])->name('api.tutorials.show');

// Steps (nested under tutorials)
Route::get('/tutorials/{tutorial:slug}/steps', [TutorialStepController::class, 'index'])->name('api.steps.index');
Route::get('/tutorials/{tutorial:slug}/steps/{step:slug}', [TutorialStepController::class, 'show'])->name('api.steps.show');

// Progress (per step, per user)
Route::middleware('auth:sanctum')->group(function () {
	// Complete a step
	Route::post('/steps/{step}/complete', [StepProgressController::class, 'complete'])
		->name('api.steps.complete');

	// Reset progress
	Route::delete('/steps/{step}/progress', [StepProgressController::class, 'reset'])
		->name('api.steps.reset');

	// User profile (XP, completed steps, etc.)
	Route::get('/me', [ProfileController::class, 'show'])->name('api.profile.show');
});
