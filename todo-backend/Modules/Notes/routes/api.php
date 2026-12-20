<?php

use Illuminate\Support\Facades\Route;
use Modules\Notes\Http\Controllers\NotesController;
use Modules\Notes\Http\Middleware\DevLogin;
use Modules\Notes\Http\Controllers\Api\V1\FolderController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('notes', NotesController::class)->only('index')->names('notes');
});

Route::prefix('v1')->name('v1.')->middleware(DevLogin::class)->group(function(){
   Route::apiResource('folders', FolderController::class);
});
    