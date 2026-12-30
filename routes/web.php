<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

// Halaman utama: jika sudah login arahkan ke Master Event, jika Guest arahkan ke halaman publik Pembicara
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('events.index')
        : redirect()->route('speakers.index');
})->name('dashboard');

// ==================== RUTE PUBLIK / GUEST (TANPA LOGIN) ====================
Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/speaker/{id}', [SpeakerController::class, 'show'])->name('speakers.detail');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');

// Autentikasi (Hanya untuk yang belum login / Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// Logout (Wajib login & method POST)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==================== RUTE WAJIB LOGIN (ADMIN, STAFF, PETUGAS) ====================
Route::middleware(['auth', 'role:admin,staff,petugas'])->group(function () {
    // Master Event
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');

    // Pembicara / Speaker (Tambah & Edit)
    Route::get('/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');

    // Tiket & Kategori (Kelola & Simpan Pemesanan)
    Route::get('/kelola-tiket', [TiketController::class, 'kelolaTiket'])->name('tiket.kelola');
    Route::post('/simpan-tiket', [TiketController::class, 'store'])->name('tiket.store');

    // Peserta & Biodata
    Route::resource('peserta', PesertaController::class)->except(['destroy', 'show']);
});

// ==================== RUTE KHUSUS ADMIN (HAPUS DATA) ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::delete('/speakers/{speaker}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');
    Route::delete('/hapus-tiket/{id}', [TiketController::class, 'destroy'])->name('tiket.destroy');
    Route::delete('/peserta/{peserta}', [PesertaController::class, 'destroy'])->name('peserta.destroy');
});