<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
Route::get('/siswa/tambah', [SiswaController::class, 'tambah'])->name('tambah');
Route::post('/siswa/tambah', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/edit/{id?}', [SiswaController::class, 'edit'])->name('edit');
Route::post('/siswa/update/{id?}', [SiswaController::class, 'update'])->name('siswa.update');
Route::match(['get', 'post', 'delete'], '/siswa/hapus/{id?}', [SiswaController::class, 'hapus'])->name('siswa.hapus');