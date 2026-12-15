<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CareRecordController;
use App\Http\Controllers\MotherController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/reports', ReportController::class)->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::resource('mothers', MotherController::class)->except(['destroy']);
    Route::delete('/mothers/{mother}', [MotherController::class, 'destroy'])->middleware('admin')->name('mothers.destroy');
    Route::get('/records/{type}', [CareRecordController::class, 'index'])->name('records.index');
    Route::get('/records/{type}/create', [CareRecordController::class, 'create'])->name('records.create');
    Route::post('/records/{type}', [CareRecordController::class, 'store'])->name('records.store');
    Route::get('/records/{type}/{record}', [CareRecordController::class, 'show'])->name('records.show');
    Route::get('/records/{type}/{record}/edit', [CareRecordController::class, 'edit'])->name('records.edit');
    Route::put('/records/{type}/{record}', [CareRecordController::class, 'update'])->name('records.update');
    Route::delete('/records/{type}/{record}', [CareRecordController::class, 'destroy'])->middleware('admin')->name('records.destroy');
});
