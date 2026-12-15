<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminLapanganController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminGaleriController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\Auth\AdminAuthController;

// HALAMAN PUBLIK
Route::get('/', [LapanganController::class, 'home'])
    ->name('home');

Route::get('/lapangan', [LapanganController::class, 'index'])
    ->name('lapangan.index');

Route::get('/lapangan/{id}', [LapanganController::class, 'show'])
    ->name('lapangan.show');

Route::get('/berita', [BeritaController::class, 'index'])
    ->name('berita.index');

Route::get('/berita/{id}', [BeritaController::class, 'show'])
    ->name('berita.show');

Route::get('/galeri', [GaleriController::class, 'index'])
    ->name('galeri.index');

Route::get('/galeri/{id}', [GaleriController::class, 'show'])
    ->name('galeri.show');

Route::get('/event', [EventController::class, 'index'])
    ->name('event.index');

Route::get('/event/{id}', [EventController::class, 'show'])
    ->name('event.show');


// LOGIN
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('login');
    
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

// HALAMAN ADMIN
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('admin.home');
    })->name('admin.dashboard');

    // Cetak PDF Lapangan
    Route::get('/lapangans/pdf', [AdminLapanganController::class, 'cetakPdf'])
        ->name('lapangans.pdf');

    // CRUD Lapangan
    Route::resource('lapangans', AdminLapanganController::class)
        ->except(['show']);

    // CRUD Berita
    Route::resource('beritas', AdminBeritaController::class)
        ->except(['show']);

    // CRUD Galeri
    Route::resource('galeris', AdminGaleriController::class)
        ->except(['show']);

    // CRUD Event
    Route::resource('events', AdminEventController::class)
        ->except(['show']);

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});