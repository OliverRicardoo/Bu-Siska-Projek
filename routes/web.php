<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlantAnalysisController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/matrix', [PlantAnalysisController::class, 'matrix'])->name('analyses.matrix');
    Route::get('/compare', [PlantAnalysisController::class, 'compare'])->name('analyses.compare');
    Route::get('/analyses/export/csv', [PlantAnalysisController::class, 'exportCsv'])->name('analyses.export');

    Route::resource('analyses', PlantAnalysisController::class)
        ->parameters(['analyses' => 'plantAnalysis']);

    Route::patch('/analyses/{plantAnalysis}/watchlist', [PlantAnalysisController::class, 'toggleWatchlist'])
        ->name('analyses.watchlist');
    Route::patch('/analyses/{plantAnalysis}/checklist', [PlantAnalysisController::class, 'updateChecklist'])
        ->name('analyses.checklist');
    Route::post('/analyses/{plantAnalysis}/notes', [PlantAnalysisController::class, 'storeNote'])
        ->name('analyses.notes.store');
    Route::post('/analyses/{plantAnalysis}/batches', [PlantAnalysisController::class, 'storeBatch'])
        ->name('analyses.batches.store');
});
