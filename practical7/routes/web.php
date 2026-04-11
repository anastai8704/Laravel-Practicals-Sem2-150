<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Secure Form Routes
|--------------------------------------------------------------------------
*/

Route::get('/secure-form', function () {
    return view('secure');
});

Route::post('/secure-form', function (Request $request) {

    $request->validate([
        'name'  => 'required|min:3',
        'email' => 'required|email'
    ]);

    return back()->with('success', 'Form submitted successfully!');
});

/*
|--------------------------------------------------------------------------
| Protected Route (Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/protected', function () {
    return "Only logged-in users can access this page.";
})->middleware(['auth']);

/*
|--------------------------------------------------------------------------
| Dashboard Route (Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dummy Profile Route (Fix profile.edit Error)
|--------------------------------------------------------------------------
*/

Route::get('/profile', function () {
    return view('dashboard');
})->middleware(['auth'])->name('profile.edit');

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';