<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/students', [App\Http\Controllers\StudentsController::class, 'index'])->name('students');
Route::get('login', [App\Http\Controllers\Auth\AuthController::class, 'index'])->name('login');
Route::post('post-login', [App\Http\Controllers\Auth\AuthController::class, 'postLogin'])->name('login.post'); 
Route::get('dashboard', [App\Http\Controllers\Auth\AuthController::class, 'dashboard']); 
Route::post('logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout'); 
Route::resource('students-ajax-crud', App\Http\Controllers\StudentsController::class);


