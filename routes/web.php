<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataKunjunganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DaftarUnitController;
use Illuminate\Support\Facades\Artisan;

//Publik
Route::get('/', [DataKunjunganController::class, 'index']);
Route::post('/form-create', [DataKunjunganController::class, 'store']);

Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/login-store', [AdminController::class, 'login_store'])->name('login.store');

//Admin
Route::middleware(['admin'])->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-tamu', [AdminController::class, 'data_tamu'])->name('data.tamu');
    Route::delete('/data-tamu/{id}', [AdminController::class, 'destroy_data_tamu'])->name('datatamu.destroy');
    Route::get('/data-unit', [DaftarUnitController::class, 'data_unit'])->name('data.unit');
    Route::post('/unit-store', [DaftarUnitController::class, 'unit_store'])->name('unit.store');
    Route::put('/unit-update/{id}', [DaftarUnitController::class, 'update'])->name('unit.update');
    Route::delete('/unit-delete/{id}', [DaftarUnitController::class, 'destroy'])->name('unit.destroy');
});

Route::get('/migrate-fresh-seed', function () {
    Artisan::call('migrate:fresh', [
        '--seed' => true
    ]);
    return "Database berhasil di migrate fresh dan seeding selesai!";
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return "Storage link berhasil dibuat!";
});