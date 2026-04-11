<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect('/students');
});

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/fetch', [StudentController::class, 'fetch']);
Route::post('/students', [StudentController::class, 'store']);     // Add
Route::post('/students/update/{id}', [StudentController::class, 'update']); // (optional)
Route::delete('/students/delete/{id}', [StudentController::class, 'destroy']); // Delete
