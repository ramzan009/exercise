<?php

use App\Http\Controllers\API\JokeController;
use App\Http\Controllers\API\VisitController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->name('api.v1.')->group(function () {

    // Получить список шуток
    Route::get('/jokes', [JokeController::class, 'index']);

    // Сохранения информации о посещении сайта
    Route::post('/visit', [VisitController::class, 'store']);

    //  Статистика посещений
    Route::get('/stats', [VisitController::class, 'stats']);
});
