<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AspirasiController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function() {

    Route::middleware('role:siswa')->prefix('siswa')->group(function() {
        Route::get('/dashboard', fn() => view('siswa.dashboard'))->name('siswa.dashboard');
        Route::get('/form', [SiswaController::class, 'form'])->name('siswa.form');

        // ⬇️ ini yang diperbaiki
        Route::post('/simpan', [AspirasiController::class, 'store'])->name('siswa.simpan');
        Route::get('/edit/{id}', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::delete('/hapus/{id}', [SiswaController::class, 'hapus'])->name('siswa.hapus');
Route::put('/update/{id}', [AspirasiController::class, 'update'])
    ->name('siswa.update');

        Route::get('/histori', [SiswaController::class, 'histori'])->name('siswa.histori');
    });

    Route::middleware('role:admin')->prefix('admin')->group(function() {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/detail/{id}', [AdminController::class, 'detail'])->name('admin.detail');
        Route::post('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    });

});
