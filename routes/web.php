<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard.admin.index');
})->name('admin.dashboard');

Route::get('/dashboard/surveyor', function () {
    return view('dashboard.surveyor.index');
})->name('surveyor.dashboard');

Route::get('/tambah-kriteria', function () {
    return view('dashboard.admin.create.tambah-kriteria');
})->name('admin.kriteria');

Route::get('/tambah-sub-kriteria', function () {
    return view('dashboard.admin.create.tambah-sub-kriteria');
})->name('admin.sub-kriteria');

Route::get('/tambah-parameter', function () {
    return view('dashboard.admin.create.tambah-parameter');
})->name('admin.parameter');

