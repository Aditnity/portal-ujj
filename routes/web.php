<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FasilitasController as AdminFasilitasController;
use App\Http\Controllers\Admin\HalamanController as AdminHalamanController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\KategoriFaqController as AdminKategoriFaqController;
use App\Http\Controllers\Admin\ProgramStudiController as AdminProgramStudiController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\TestimoniController as AdminTestimoniController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

/* --------------------------------------------------------------------------
 * Rute Publik
 * -------------------------------------------------------------------------- */

Route::get('/', BerandaController::class)->name('beranda');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/halaman/{slug}', [HalamanController::class, 'show'])->name('halaman.show');

Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [ProgramStudiController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FasilitasController::class, 'show'])->name('fasilitas.show');

Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');

/* --------------------------------------------------------------------------
 * Rute Admin (Praktikum 8: tampilan dengan data contoh, belum ada autentikasi
 * dan belum ada aksi tulis ke database)
 * -------------------------------------------------------------------------- */

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::get('/berita/{id}/edit', [AdminBeritaController::class, 'edit'])->whereNumber('id')->name('berita.edit');

    Route::get('/halaman', [AdminHalamanController::class, 'index'])->name('halaman.index');
    Route::get('/halaman/create', [AdminHalamanController::class, 'create'])->name('halaman.create');
    Route::get('/halaman/{id}/edit', [AdminHalamanController::class, 'edit'])->whereNumber('id')->name('halaman.edit');

    Route::get('/program-studi', [AdminProgramStudiController::class, 'index'])->name('program-studi.index');
    Route::get('/program-studi/create', [AdminProgramStudiController::class, 'create'])->name('program-studi.create');
    Route::get('/program-studi/{id}/edit', [AdminProgramStudiController::class, 'edit'])->whereNumber('id')->name('program-studi.edit');

    Route::get('/fasilitas', [AdminFasilitasController::class, 'index'])->name('fasilitas.index');
    Route::get('/fasilitas/create', [AdminFasilitasController::class, 'create'])->name('fasilitas.create');
    Route::get('/fasilitas/{id}/edit', [AdminFasilitasController::class, 'edit'])->whereNumber('id')->name('fasilitas.edit');

    Route::get('/hero-slide', [AdminHeroSlideController::class, 'index'])->name('hero-slide.index');
    Route::get('/hero-slide/create', [AdminHeroSlideController::class, 'create'])->name('hero-slide.create');
    Route::get('/hero-slide/{id}/edit', [AdminHeroSlideController::class, 'edit'])->whereNumber('id')->name('hero-slide.edit');

    Route::get('/testimoni', [AdminTestimoniController::class, 'index'])->name('testimoni.index');
    Route::get('/testimoni/create', [AdminTestimoniController::class, 'create'])->name('testimoni.create');
    Route::get('/testimoni/{id}/edit', [AdminTestimoniController::class, 'edit'])->whereNumber('id')->name('testimoni.edit');

    Route::get('/site-link', [AdminSiteLinkController::class, 'index'])->name('site-link.index');
    Route::get('/site-link/create', [AdminSiteLinkController::class, 'create'])->name('site-link.create');
    Route::get('/site-link/{id}/edit', [AdminSiteLinkController::class, 'edit'])->whereNumber('id')->name('site-link.edit');

    Route::get('/kategori-faq', [AdminKategoriFaqController::class, 'index'])->name('kategori-faq.index');
    Route::get('/kategori-faq/create', [AdminKategoriFaqController::class, 'create'])->name('kategori-faq.create');
    Route::get('/kategori-faq/{id}/edit', [AdminKategoriFaqController::class, 'edit'])->whereNumber('id')->name('kategori-faq.edit');

    Route::get('/faq', [AdminFaqController::class, 'index'])->name('faq.index');
    Route::get('/faq/create', [AdminFaqController::class, 'create'])->name('faq.create');
    Route::get('/faq/{id}/edit', [AdminFaqController::class, 'edit'])->whereNumber('id')->name('faq.edit');
});
