<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/', function () {
    return view('auth.login');
})->name('login');

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');
