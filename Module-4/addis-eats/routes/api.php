<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentWebhookController;
use App\Http\Controllers\Api\V1\RestaurantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'login');
    });

    Route::controller(DishController::class)->group(function () {
        Route::get('/dishes', 'index');
        Route::get('/dishes/{dish}', 'show')->whereNumber('dish');
        Route::patch('/dishes/{id}', 'update')->whereNumber('dish');
        Route::post('/dishes', 'store');
        Route::delete('/dishes/{id}', 'destroy')->whereNumber('dish');

    });

    Route::controller(RestaurantController::class)->group(function () {
        Route::get('/restaurants', 'index');
        Route::post('/restaurants', 'store');
        Route::get('/restaurants/{id}', 'show')->whereNumber('id');
        Route::patch('/restaurants/{id}', 'update')->whereNumber('id');
        Route::delete('/restaurants/{id}', 'destroy')->whereNumber('id');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders', 'index');
        Route::get('/orders/{order}', 'show');
        Route::get('/orders/{order}/status', 'status');
        Route::patch('/orders/{order}/status', 'updateStatus');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('orders', [OrderController::class, 'store']);
    });


    Route::get('/me', fn(\Illuminate\Http\Request $request) => $request->user());

    Route::post('webhooks/payments', PaymentWebhookController::class)
        ->middleware('verify.webhook');

});

