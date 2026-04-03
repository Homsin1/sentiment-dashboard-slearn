<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-management', [DashboardController::class, 'dataManagement'])->name('data.management');
    Route::post('/upload', [DashboardController::class, 'upload'])->name('data.upload');
    Route::post('/truncate', [DashboardController::class, 'truncate'])->name('data.truncate');
    Route::get('/export-pdf', [DashboardController::class, 'exportPDF'])->name('export.pdf');
    Route::get('/export-excel', [DashboardController::class, 'exportExcel'])->name('export.excel');
    Route::get('/api/stats', [DashboardController::class, 'getStats'])->name('api.stats');
    Route::put('/review/{id}', [DashboardController::class, 'updateReview'])->name('review.update');
    Route::delete('/review/{id}', [DashboardController::class, 'deleteReview'])->name('review.delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';