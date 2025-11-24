<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalonPenerimaController;
use App\Http\Controllers\KriteriaUtamaController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/kriteria-utama', [KriteriaUtamaController::class, 'index']);
// Route::post('/periodes', [App\Http\Controllers\PeriodeController::class, 'store']);

Route::middleware('auth:sanctum')->group(function(){

    Route::controller(AuthController::class)->group(function() {
        Route::post('/register', 'register');
        Route::get('/me', 'profile');
    });

    Route::controller(CalonPenerimaController::class)->group(function() {
        Route::get('/calon-penerima', 'index');
        Route::post('/calon-penerima', 'store');
        Route::get('/calon-penerima/{id}', 'show');
        Route::put('/calon-penerima/{id}', 'update');
        Route::delete('/calon-penerima/{id}', 'destroy');
    });
});