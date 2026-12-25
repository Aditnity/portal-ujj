<?php

use App\Http\Controllers\BantuanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('beranda');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/halaman/{slug}', [HalamanController::class, 'show'])->name('halaman.show');

Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [ProgramStudiController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FasilitasController::class, 'show'])->name('fasilitas.show');

Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
