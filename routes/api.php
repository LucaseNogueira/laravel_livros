<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LivroController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/token', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('livros', [LivroController::class, 'index']);
        Route::post('livros', [LivroController::class, 'store']);
    });
});
