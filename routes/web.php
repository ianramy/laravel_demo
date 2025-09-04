<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\TutorialStepController;
use App\Http\Controllers\StepProgressController;

// Home → show all tutorials
Route::get('/', [TutorialController::class, 'index'])->name('tutorials.index');

// Show a specific tutorial (with steps)
Route::get('/tutorials/{tutorial:slug}', [TutorialController::class, 'show'])->name('tutorials.show');

// Show a specific step inside a tutorial
Route::get('/tutorials/{tutorial:slug}/steps/{step:slug}', [TutorialStepController::class, 'show'])
	->name('steps.show');

// Mark a step as completed (awards XP, saves progress)
Route::post('/steps/{step}/complete', [StepProgressController::class, 'complete'])
	->name('steps.complete');

// Reset progress for a step (optional extra)
Route::delete('/steps/{step}/progress', [StepProgressController::class, 'reset'])
	->name('steps.reset');

// Maybe a user profile page to see earned XP + progress
Route::get('/profile', fn () => view('profile'))->middleware('auth')->name('profile');
