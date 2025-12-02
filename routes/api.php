<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalonPenerimaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaUtamaController;
use App\Http\Controllers\HasilPerhitunganController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/index', [DashboardController::class, 'surveyorDashboard'])->name('index');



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