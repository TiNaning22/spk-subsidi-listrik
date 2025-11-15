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

Route::get('/kriteria', function () {
    return view('dashboard.admin.kriteria-utama');
})->name('admin.kriteria');

Route::get('/tambah-kriteria', function () {
    return view('dashboard.admin.create.tambah-kriteria');
})->name('admin.tambah-kriteria');

Route::get('/sub-kriteria', function () {
    return view('dashboard.admin.sub-kriteria');
})->name('admin.sub-kriteria');

Route::get('/tambah-sub-kriteria', function () {
    return view('dashboard.admin.create.tambah-sub-kriteria');
})->name('admin.tambah.sub-kriteria');

Route::get('/parameter', function () {
    return view('dashboard.admin.parameter');
})->name('admin.parameter');

Route::get('/tambah-parameter', function () {
    return view('dashboard.admin.create.tambah-parameter');
})->name('admin.tambah-parameter');

Route::get('/user', function () {
    return view('dashboard.admin.user');
})->name('admin.user');
Route::get('/tambah-user', function () {
    return view('dashboard.admin.create.tambah-user');
})->name('admin.tambah-user');

Route::get('/hasil-perhitungan', function () {
    return view('dashboard.admin.laporan.hasil-perhitungan');
})->name('laporan.hasil-perhitungan');

Route::get('/calon-penerima', function () {
    return view('dashboard.surveyor.calon-penerima');
})->name('surveyor.calon-penerima');

Route::get('/tambah-calon-penerima', function () {
    return view('dashboard.surveyor.tambah-calon-penerima');
})->name('surveyor.tambah-calon-penerima');



