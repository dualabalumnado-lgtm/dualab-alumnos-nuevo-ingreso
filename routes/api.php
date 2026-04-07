<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MentorController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/datos', function () {
    return response()->json([
        'message' => '¡Hola desde Laravel API! ',
        'timestamp' => now()
    ]);
});


Route::get('/eventos', [EventoController::class, 'index']);
Route::post('/eventos', [EventoController::class, 'store']);
Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);
Route::put('/eventos/{id}', [EventoController::class, 'update']);
Route::post('/mentor', [MentorController::class, 'chat']);
Route::post('/login',  [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
});