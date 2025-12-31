<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\CalonPenerimaController;
use App\Http\Controllers\KriteriaUtamaController;
use App\Http\Controllers\ParameterNilaiController;
use App\Http\Controllers\HasilPerhitunganController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Route::get('/dashboard', function () {
//     return view('dashboard.admin.index');
// })->name('admin.dashboard');

// Route::get('/dashboard/surveyor', function () {
//     return view('dashboard.surveyor.index');
// })->name('surveyor.dashboard');

Route::get('/surveyor/dashboard', [DashboardController::class, 'surveyorDashboard'])
    ->name('surveyor.dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
    ->name('admin.dashboard');

Route::prefix('kriteria-utama')->name('admin.')->group(function () {
    Route::get('/', [KriteriaUtamaController::class, 'index'])->name('kriteria');
    Route::get('/create', [KriteriaUtamaController::class, 'create'])->name('tambah-kriteria');
    Route::post('/', [KriteriaUtamaController::class, 'store'])->name('kriteria.store');
    Route::get('/{id}', [KriteriaUtamaController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [KriteriaUtamaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [KriteriaUtamaController::class, 'update'])->name('update');
    Route::delete('/{id}', [KriteriaUtamaController::class, 'destroy'])->name('destroy.kriteria');
    Route::post('/{id}/toggle-status', [KriteriaUtamaController::class, 'toggleStatus'])->name('toggle-status');
});

Route::prefix('sub-kriteria')->name('admin.')->group(function () {
    Route::get('/', [SubKriteriaController::class, 'index'])->name('sub-kriteria');
    Route::get('/create', [SubKriteriaController::class, 'create'])->name('tambah.sub-kriteria');
    Route::post('/', [SubKriteriaController::class, 'store'])->name('sub-kriteria.store');
    Route::get('/{id}', [SubKriteriaController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [SubKriteriaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [SubKriteriaController::class, 'update'])->name('update');
    Route::delete('/{id}', [SubKriteriaController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [SubKriteriaController::class, 'toggleStatus'])->name('toggle-status');
    
    // Route tambahan untuk API
    Route::get('/kriteria-utama/{kriteriaUtamaId}', [SubKriteriaController::class, 'getByKriteriaUtama'])->name('by-kriteria-utama');
    Route::get('/bobot-summary/{kriteriaUtamaId}', [SubKriteriaController::class, 'getBobotSummary'])->name('bobot-summary');
});

Route::prefix('parameter')->name('admin.')->group(function () {
    Route::get('/', [ParameterNilaiController::class, 'index'])->name('parameter');
    Route::get('/create', [ParameterNilaiController::class, 'create'])->name('tambah-parameter');
    Route::post('/', [ParameterNilaiController::class, 'store'])->name('parameter.store');
    Route::get('/{id}', [ParameterNilaiController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [ParameterNilaiController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ParameterNilaiController::class, 'update'])->name('update');
    Route::delete('/{id}', [ParameterNilaiController::class, 'destroy'])->name('destroy');
    
    // Route tambahan untuk API
    Route::get('/sub-kriteria/{subKriteriaId}', [ParameterNilaiController::class, 'getBySubKriteria'])->name('by-sub-kriteria');
    Route::post('/update-urutan', [ParameterNilaiController::class, 'updateUrutan'])->name('update-urutan');
});

// Route::get('/user', function () {
//     return view('dashboard.admin.user');
// })->name('admin.user');
// Route::get('/tambah-user', function () {
//     return view('dashboard.admin.create.tambah-user');
// })->name('admin.tambah-user');

Route::post('/user', [AuthController::class, 'register'])->name('register.user');

Route::name('admin.')->group(function () {
    Route::get('user', [AuthController::class, 'index'])->name('user');
    Route::get('/tambah-user', [AuthController::class, 'showRegisterForm'])->name('tambah-user');
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

Route::get('/hasil-perhitungan', function () {
    return view('dashboard.admin.laporan.hasil-perhitungan');
})->name('laporan.hasil-perhitungan');

// Route untuk Calon Penerima
Route::name('surveyor.')->group(function () {

    Route::get('/calon-penerima', [CalonPenerimaController::class, 'index'])
        ->name('calon-penerima');

    Route::get('/tambah-calon-penerima', [CalonPenerimaController::class, 'create'])
        ->name('tambah-calon-penerima');

    Route::post('/calon-penerima', [CalonPenerimaController::class, 'store'])
        ->name('calon-penerima.store');

    Route::get('/calon-penerima/{id}', [CalonPenerimaController::class, 'show'])
        ->name('calon-penerima.show');

    Route::get('/calon-penerima/{id}/edit', [CalonPenerimaController::class, 'edit'])
        ->name('calon-penerima.edit');

    Route::put('/calon-penerima/{id}', [CalonPenerimaController::class, 'update'])
        ->name('calon-penerima.update');

    Route::delete('/calon-penerima/{id}', [CalonPenerimaController::class, 'destroy'])
        ->name('calon-penerima.destroy');
});

// Route Penilaian
Route::name('admin.')->group(function () {
    Route::get('/master/penilaian', [PenilaianController::class, 'index'])->name('master.penilaian');
    Route::get('/penilaian/{id}', [PenilaianController::class, 'create'])->name('penilaian');
    Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/penilaian/{id}/detail', [PenilaianController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PenilaianController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PenilaianController::class, 'destroy'])->name('destroy');
});

Route::prefix('hasil')->name('hasil.')->group(function () {
    Route::get('/perhitungan', [HasilPerhitunganController::class, 'index'])->name('perhitungan');
    Route::get('/detail/{id}', [HasilPerhitunganController::class, 'show'])->name('show');
    Route::post('/calculate', [HasilPerhitunganController::class, 'calculate'])->name('calculate');
    Route::post('/recalculate-normalization', [HasilPerhitunganController::class, 'recalculateNormalization'])->name('recalculate');
    Route::get('/perhitungan/export', [HasilPerhitunganController::class, 'export'])->name('export');
    Route::get('perhitugnan/export/excel', [HasilPerhitunganController::class, 'exportExcel'])->name('perhitungan.export.excel');
    Route::get('/export/pdf', [HasilPerhitunganController::class, 'exportPdf'])->name('perhitungan.export.pdf');
    Route::get('/hasil-perhitungan/check-data', [HasilPerhitunganController::class, 'checkData'])->name('perhitungan.check.data');
});

Route::name('admin.')->group(function () {
    Route::get('/periode', [App\Http\Controllers\PeriodeController::class, 'index'])->name('periode');
    Route::get('/periode/create', [App\Http\Controllers\PeriodeController::class, 'create'])->name('tambah.periode');
    Route::post('/periode', [App\Http\Controllers\PeriodeController::class, 'store'])->name('periode.store');
});



