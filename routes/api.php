<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculadoraController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/sumar',[CalculadoraController::Class, 'sumar']);
Route::post('/resta',[CalculadoraController::Class, 'resta']);

Route::post('/multiplica',[CalculadoraController::Class, 'multiplica']);
Route::post('/dividir',[CalculadoraController::Class, 'dividir']);
