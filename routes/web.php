<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendaftarController;
use App\Http\Middleware\HanyaAdmin;
use App\Models\Gelombang;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('landing.index');
Route::view('/about', 'landing.about')->name('landing.about');
Route::view('/courses', 'landing.courses')->name('landing.courses');
Route::view('/team', 'landing.team')->name('landing.team');
Route::view('/testimonial', 'landing.testimonial')->name('landing.testimonial');
Route::view('/contact', 'landing.contact')->name('landing.contact');


// Route::get('/', fn () => view('beranda', [
//     'gelombang' => Gelombang::orderBy('mulai')->get(),
//     'aktif' => Gelombang::aktif(),
// ]))->name('beranda');

Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'auth.daftar')->name('daftar');
    Route::view('/masuk', 'auth.masuk')->name('login');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:10,1');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
    Route::get('/dashboard', [PendaftarController::class, 'dashboard'])->name('dashboard');
    Route::get('/formulir', [PendaftarController::class, 'formulir'])->name('formulir');
    Route::post('/formulir', [PendaftarController::class, 'simpan']);
    Route::post('/berkas', [PendaftarController::class, 'unggah'])->name('berkas.unggah');
    Route::get('/berkas/{berkas}', [PendaftarController::class, 'lihatBerkas'])->name('berkas.lihat');
    Route::post('/kirim', [PendaftarController::class, 'kirim'])->name('kirim');
    Route::get('/bukti', [PendaftarController::class, 'bukti'])->name('bukti');

    Route::middleware(HanyaAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/ekspor', [AdminController::class, 'ekspor'])->name('ekspor');
        Route::get('/gelombang', [AdminController::class, 'gelombang'])->name('gelombang');
        Route::post('/gelombang/{gelombang}', [AdminController::class, 'simpanGelombang'])->name('gelombang.simpan');
        Route::get('/pendaftar/{pendaftar}', [AdminController::class, 'show'])->name('show');
        Route::post('/pendaftar/{pendaftar}', [AdminController::class, 'status'])->name('status');
    });
});
