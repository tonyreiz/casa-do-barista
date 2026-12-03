<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\ProdutoController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PerfilController;



Route::prefix('v1')->group(function () {


    // STATUS DA API
    Route::get('/status', [StatusController::class, 'index']);

    // PRODUTO
    Route::get('/produto', [ProdutoController::class, 'index']);

    // LOGIN PÚBLICO COM LIMITE DE TENTATIVAS

    Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); //5 TENTATIVAS POR MINUTOS

    // REQUER TOKEN SANCTUM VÁLIDO
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/perfil', [PerfilController::class, 'show']);
        Route::patch('/perfil', [PerfilController::class, 'update']);
    });
});
