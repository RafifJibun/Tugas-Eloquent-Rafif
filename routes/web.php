<?php

use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController; 
use Illuminate\Support\Facades\Route;

Route::get('/Karyawan', [KaryawanController::class, 'index']);

// Route CRUD Karyawan
Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan');
Route::get('/karyawan/tambah', [KaryawanController::class, 'show'])->name('karyawan.tambah');
Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.create');
Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
Route::get('/karyawan/{id}', [KaryawanController::class, 'edit'])->name('karyawan.edit');     
Route::delete('/karyawan/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.delete');

// Route CRUD Absensi
Route::resource('absensi', AbsensiController::class)->only(['index', 'create', 'store', 'destroy']);