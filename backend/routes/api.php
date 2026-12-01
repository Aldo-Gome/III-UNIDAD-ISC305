<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hola', function () {
return response()->json([
'mensaje' => 'Hola mundo desde mi API Laravel',
'asignatura' => 'ISC-305 Programación Web',
]);
});

Route::post('/login', [AuthController::class, 'login'])
->middleware('throttle:6,1');
Route::middleware(['auth:sanctum', 'throttle:6,1'])
->group(function () {


    Route::get('/personas', [PersonaController::class, 'index']);
    Route::get('/personas/{id}', [PersonaController::class, 'show'])
        ->whereNumber('id');

    Route::post('/personas', [PersonaController::class, 'store']);

    Route::put('/personas/{id}', [PersonaController::class, 'update'])
        ->whereNumber('id');

    Route::delete('/personas/{id}', [PersonaController::class, 'destroy'])
        ->whereNumber('id');
  });