<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function() {

    Route::middleware('role:siswa')->prefix('siswa')->group(function() {
        Route::get('/dashboard', fn() => view('siswa.dashboard'))->name('siswa.dashboard');
        Route::get('/form', [SiswaController::class, 'form'])->name('siswa.form');
        Route::post('/simpan', [SiswaController::class, 'simpan'])->name('siswa.simpan');
        Route::get('/histori', [SiswaController::class, 'histori'])->name('siswa.histori');
    });

    Route::middleware('role:admin')->prefix('admin')->group(function() {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/detail/{id}', [AdminController::class, 'detail'])->name('admin.detail');
        Route::post('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    });

});
