<?php

use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\PesertaApiController;
use App\Http\Controllers\Api\SpeakerApiController;
use App\Http\Controllers\Api\TiketApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tambahkan prefix nama 'api.' agar nama rute API tidak menimpa rute web Blade
Route::name('api.')->group(function () {
    Route::apiResource('events', EventApiController::class);
    Route::apiResource('speakers', SpeakerApiController::class);
    Route::apiResource('tiket', TiketApiController::class);
    Route::apiResource('peserta', PesertaApiController::class);
});