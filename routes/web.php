<?php

use App\Http\Controllers\Web\VisitController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])
    ->group(function () {
        // Главная страница.
        Route::get('/dashboard', [VisitController::class, 'index'])->name('dashboard');
    });
