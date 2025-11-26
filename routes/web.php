<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () { 
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/loguot', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function() {
    Route::resource('posts', PostController::class);
});

