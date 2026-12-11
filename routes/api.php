<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PlatilloController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(JwtMiddleware::class)->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    //Route::get('/cantantes', [CantanteController::class, 'index']);
    //Route::post('/cantantes', [CantanteController::class, 'store']);
    //Route::get('/cantantes/{id}', [CantanteController::class, 'show']);
    //Route::put('/cantantes/{id}', [CantanteController::class, 'update']);
    //Route::delete('/cantantes/{id}', [CantanteController::class, 'destroy']);

    //Route::get('/canciones/obtener-duracion/{direccion}', [CancionController::class, 'obtenerDuracion'])
        //->whereIn('direccion', ['asc', 'desc']);

    //Route::get('/canciones', [CancionController::class, 'index']);
    //Route::post('/canciones', [CancionController::class, 'store']);
    //Route::get('/canciones/{id}', [CancionController::class, 'show']);
    //Route::put('/canciones/{id}', [CancionController::class, 'update']);
    //Route::delete('/canciones/{id}', [CancionController::class, 'destroy']);

    Route::get('/categorias', [CategoriaController::class, 'index']);
    Route::post('/categorias', [CategoriaController::class, 'store']);
    Route::get('/categorias/{id}', [CategoriaController::class, 'show']);
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update']);
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy']);

    Route::get('/platillos', [PlatilloController::class, 'index']);
    Route::post('/platillos', [PlatilloController::class, 'store']);
    Route::get('/platillos/{id}', [PlatilloController::class, 'show']);
    Route::put('/platillos/{platillo}', [PlatilloController::class, 'update']);
    Route::delete('/platillos/{platillo}', [PlatilloController::class, 'destroy']);
});
