<?php

use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\RestaurantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    Route::controller(DishController::class)->group(function () {
        Route::get('/dishes', 'index');
        Route::get('/dishes/{dish}', 'show');
        Route::patch('/dishes/{id}', 'update');
        Route::post('/dishes', 'store');
        Route::delete('/dishes/{id}', 'destroy');

    });

    Route::controller(RestaurantController::class)->group(function () {
        Route::get('/restaurants', 'index');
        Route::post('/restaurants', 'store');
        Route::get('/restaurants/{id}', 'show');
        Route::patch('/restaurants/{id}', 'update');
        Route::delete('/restaurants/{id}', 'destroy');
    });

});

