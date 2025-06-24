<?php

use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EmpresasController;
use App\Http\Controllers\GoogleSheetsController;
use App\Http\Controllers\VistasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->get('/motivational', function (Request $request) {
   $response = Http::get('https://zenquotes.io/api/random');
   return response()->json($response->json()[0]);
});


Route::middleware('auth:sanctum')->apiResource('configuraciones', ConfiguracionController::class);
Route::get('empresas/dashboard', [EmpresasController::class, 'dashboard']);
Route::middleware('auth:sanctum')->apiResource('empresas', EmpresasController::class);
Route::middleware('auth:sanctum')->apiResource('vistas', VistasController::class);
Route::middleware('auth:sanctum')->get('google-sheets', [GoogleSheetsController::class, 'index']);
Route::middleware('auth:sanctum')->get('google-sheets/names', [GoogleSheetsController::class, 'getSheetsNames']);
Route::post('google-sheets/updateLine/{id}', [GoogleSheetsController::class, 'updateLine']);
