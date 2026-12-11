<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'form'])->name('form');
Route::post('/simpan', [MahasiswaController::class, 'simpan'])->name('simpan');
Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('tampil');
Route::post('/hapus', [MahasiswaController::class, 'hapus'])->name('hapus');