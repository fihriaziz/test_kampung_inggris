<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AuthenticatedController;
use App\Http\Controllers\TaskController;

Route::post('/login', [AuthenticatedController::class, 'login']);

Route::middleware('auth.token')->group(function () {
    Route::controller(TaskController::class)
        ->prefix('/tasks')
        ->group(function () {
            Route::get('/', 'list');
            Route::post('/', 'store');
            Route::get('/{id}', 'show');
            Route::put('/{id}', 'update');
            Route::delete('/{id}', 'destroy');
        });
});
