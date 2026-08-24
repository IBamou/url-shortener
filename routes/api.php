<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/{shortCode}', [UrlController::class, 'redirect']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/urls', [UrlController::class, 'index']);
    Route::post('/urls', [UrlController::class, 'store']);
    Route::get('/urls/{id}', [UrlController::class, 'show']);
    Route::delete('/urls/{id}', [UrlController::class, 'destroy']);
    Route::get('/stats/{shortCode}', [UrlController::class, 'stats']);
});
