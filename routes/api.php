<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransactionController;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('transactions', TransactionController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names([
            'index' => 'api.transactions.index',
            'store' => 'api.transactions.store',
            'update' => 'api.transactions.update',
            'destroy' => 'api.transactions.destroy',
        ]);
    });