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
 * Rute Publik (hanya GET)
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
 * Rute Admin
 * -------------------------------------------------------------------------- */

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        $resources = [
            'berita' => AdminBeritaController::class,
            'halaman' => AdminHalamanController::class,
            'program-studi' => AdminProgramStudiController::class,
            'fasilitas' => AdminFasilitasController::class,
            'hero-slide' => AdminHeroSlideController::class,
            'testimoni' => AdminTestimoniController::class,
            'site-link' => AdminSiteLinkController::class,
            'kategori-faq' => AdminKategoriFaqController::class,
            'faq' => AdminFaqController::class,
        ];

        foreach ($resources as $uri => $controller) {
            Route::get("/{$uri}", [$controller, 'index'])->name("{$uri}.index");
            Route::get("/{$uri}/create", [$controller, 'create'])->name("{$uri}.create");
            Route::post("/{$uri}", [$controller, 'store'])->name("{$uri}.store");
            Route::get("/{$uri}/{id}/edit", [$controller, 'edit'])->whereNumber('id')->name("{$uri}.edit");
            Route::match(['put', 'patch'], "/{$uri}/{id}", [$controller, 'update'])->whereNumber('id')->name("{$uri}.update");
            Route::delete("/{$uri}/{id}", [$controller, 'destroy'])->whereNumber('id')->name("{$uri}.destroy");
        }
    });
});
