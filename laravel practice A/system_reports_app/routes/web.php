<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\SystemReportController;

Route::get('/', function () {
    return redirect()->route('reports.index');
});

Route::get('/reports', [SystemReportController::class, 'index'])->name('reports.index');
Route::get('/reports/create', [SystemReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [SystemReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{id}/edit', [SystemReportController::class, 'edit'])->name('reports.edit');
Route::put('/reports/{id}', [SystemReportController::class, 'update'])->name('reports.update');
Route::delete('/reports/{id}', [SystemReportController::class, 'destroy'])->name('reports.destroy');
