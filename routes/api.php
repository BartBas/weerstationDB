<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeatherDataController;
use App\Http\Controllers\WeatherStationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function() {
    Route::post('/changePassword', [UserController::class, 'changePassword']);

    Route::get('/nameList', [WeatherStationController::class, 'nameList']);
    Route::patch('/changeWeatherStationName', [WeatherStationController::class, 'changeWeatherStationName']);
    Route::post('/createWeatherStation', [WeatherStationController::class, 'createWeatherStation']);

    Route::post('/weatherData', [WeatherDataController::class, 'createWeatherData']);
    Route::get('/weatherData', [WeatherDataController::class, 'getWeatherData']);
});
