<?php

use App\Http\Controllers\ApiAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('jwt.auth')->group(function () {
    Route::get('/me', [ApiAuthController::class, 'me']);
});