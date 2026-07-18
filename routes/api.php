<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\PonenteController;
use App\Http\Controllers\AsistenteController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::apiResource('eventos', EventoController::class);
Route::apiResource('ponentes', PonenteController::class);
Route::apiResource('asistentes', AsistenteController::class);

Route::post('eventos/{evento}/registrar-asistentes', [EventoController::class, 'registrarAsistentes']);