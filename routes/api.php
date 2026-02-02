<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::put('{order}', [OrderController::class, 'update']);
        Route::delete('{order}', [OrderController::class, 'delete']);

        Route::post('{order}/pay', [OrderPaymentController::class, 'create']);
        Route::get('{order}/payments', [OrderPaymentController::class, 'index']);
    });
    Route::get('payments', [OrderPaymentController::class, 'index']);
});
