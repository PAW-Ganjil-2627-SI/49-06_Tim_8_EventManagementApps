<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('events.index');
})->name('dashboard');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/login-as/{role}', [AuthController::class, 'loginAs'])->name('login.as');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/speaker/{id}', [SpeakerController::class, 'show'])->name('speakers.detail');

Route::middleware(['auth', 'role:admin,staff,petugas'])->group(function () {
    Route::get('/speakers/create', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');
});

Route::delete('/speakers/{speaker}', [SpeakerController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('speakers.destroy');

Route::middleware(['auth', 'role:admin,staff,petugas'])->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
});

Route::delete('/events/{event}', [EventController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('events.destroy');

Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');

Route::middleware(['auth', 'role:admin,staff,petugas'])->group(function () {
    Route::get('/kelola-tiket', [TiketController::class, 'kelolaTiket'])->name('tiket.kelola');
    Route::post('/simpan-tiket', [TiketController::class, 'store'])->name('tiket.store');
});

Route::delete('/hapus-tiket/{id}', [TiketController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('tiket.destroy');

Route::middleware(['auth', 'role:admin,staff,petugas'])->group(function () {
    Route::resource('peserta', PesertaController::class)->except(['destroy', 'show']);
});

Route::delete('/peserta/{peserta}', [PesertaController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('peserta.destroy');

Route::get('/api/events', function () {
    return response()->json(\App\Models\Event::all());
});