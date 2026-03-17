<?php

use App\Http\Controllers\WeatherController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::prefix('weather')->group(function () {
    Route::get('/latest',       [WeatherController::class, 'latest']);
    Route::get('/summary',      [WeatherController::class, 'summary']);
    Route::get('/extreme',      [WeatherController::class, 'extreme']);
    Route::get('/compare',      [WeatherController::class, 'compare']);
    Route::get('/station/{id}', [WeatherController::class, 'byStation']);
});

Route::prefix('favorites')->group(function () {

    Route::get('/weather',  [FavoriteController::class, 'weather']);

    Route::get('/',         [FavoriteController::class, 'index']);
    Route::post('/',        [FavoriteController::class, 'store']);
    Route::delete('/{id}',  [FavoriteController::class, 'destroy']);
});
