<?php

use App\Http\Controllers\Auth\LoginController;

Route::get('/', fn() => redirect()->route('login.show'));

Route::get('/login', [LoginController::class, 'show'])->name('login.show');
Route::post('/login', [LoginController::class, 'handle'])->name('login.handle');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// placeholders only (no module work yet)
Route::get('/module2', fn() => 'Module 2 placeholder')->name('module2.placeholder');
Route::get('/module3', fn() => 'Module 3 placeholder')->name('module3.placeholder');
Route::get('/module4', fn() => 'Module 4 placeholder')->name('module4.placeholder');
Route::get('/module2', function () {
    return view('user.dashboard');
})->name('module2.placeholder');
Route::get('/module3', function () {
    return view('admin.dashboard');
})->name('module3.placeholder');
Route::get('/module4', function () {
    return view('president.dashboard');
})->name('module4.placeholder');

