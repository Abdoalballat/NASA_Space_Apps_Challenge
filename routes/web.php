<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\MapController;

Route::view('/', 'index')->name('home');

Route::get('/assessment', [AssessmentController::class, 'index'])->name('assessment.index');

Route::post('/assessment/analyze', [AssessmentController::class, 'analyze'])->name('assessment.analyze');

Route::get('/results', [AssessmentController::class, 'results'])->name('results.index');

Route::get('/map', [MapController::class, 'index'])->name('map.index');