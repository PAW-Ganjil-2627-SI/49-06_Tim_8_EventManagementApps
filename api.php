<?php

use App\Http\Controllers\Api\EventApiController;
use Illuminate\Support\Facades\Route;

// Endpoint REST API Master Event (Tanpa Login)
Route::apiResource('events', EventApiController::class);