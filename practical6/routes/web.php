<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect('/upload');
});

Route::get('/upload', [StudentController::class, 'create']);
Route::post('/upload', [StudentController::class, 'store']);
Route::get('/students', [StudentController::class, 'index']);