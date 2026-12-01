<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\SpeakerController;

// Halaman login untuk pengguna yang belum login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Semua halaman berikut wajib login.
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/peserta');

    // === FITUR PESERTA (ANGGOTA TIM) ===
    // Admin dan Petugas: lihat, tambah, dan ubah.
    // Tidak mendaftarkan destroy dan show.
    Route::resource('peserta', PesertaController::class)
        ->except(['destroy', 'show'])
        ->middleware('role:admin,petugas');

    // Hanya Admin yang boleh menghapus.
    Route::delete('/peserta/{peserta}', [
        PesertaController::class,
        'destroy',
    ])
        ->middleware('role:admin')
        ->name('peserta.destroy');

    // === FITUR TIKET & KATEGORI (REVALDI) ===
    // Admin dan Petugas: kelola dan simpan tiket.
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/kelola-tiket', [TiketController::class, 'kelolaTiket'])->name('tiket.kelola');
        Route::post('/simpan-tiket', [TiketController::class, 'store'])->name('tiket.store');
    });

    // Hanya Admin yang boleh menghapus tiket.
    Route::delete('/hapus-tiket/{id}', [TiketController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('tiket.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    // === FITUR PEMBICARA / SPEAKER (NASTITI) ===
    Route::resource('speaker', SpeakerController::class)
        ->except(['destroy'])
        ->middleware('role:admin,petugas');

    Route::delete('/speaker/{speaker}', [SpeakerController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('speaker.destroy');  
});