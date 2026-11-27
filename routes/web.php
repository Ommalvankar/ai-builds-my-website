<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{project}/review', [ProjectController::class, 'review'])->name('projects.review');
Route::post('/projects/{project}/resolve', [ProjectController::class, 'resolve'])->name('projects.resolve');
Route::post('/projects/{project}/retry', [ProjectController::class, 'retryGeneration'])->name('projects.retry');
Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::post('/projects/{project}/sections/{section}', [ProjectController::class, 'updateSection'])->name('projects.sections.update');
Route::post('/projects/{project}/sections/{section}/regenerate', [ProjectController::class, 'regenerateSection'])->name('projects.sections.regenerate');
Route::post('/projects/{project}/publish', [ProjectController::class, 'publish'])->name('projects.publish');
Route::get('/s/{slug}', [ProjectController::class, 'publicSite'])->name('projects.public');