<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\Api\V1\AuthController;


Route::prefix('v1/auth')->name('v1.auth')->group(function (){
    Route::post('resgister', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
    
    Route::middleware('auth:api')->group(function (){
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});