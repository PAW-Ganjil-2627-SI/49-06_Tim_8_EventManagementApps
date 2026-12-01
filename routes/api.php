<?php

use App\Http\Controllers\Api\EventApiController;
use Illuminate\Support\Facades\Route;

// Endpoint REST API Master Event (Tanpa Login)
Route::apiResource('events', EventApiController::class);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\Api\PesertaApiController;

Route::apiResource('peserta', PesertaApiController::class);
