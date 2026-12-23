<?php

use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckToken;
use Modules\Notes\Http\Controllers\Api\V1\FolderController;
use Modules\Notes\Http\Controllers\Api\V1\NoteController;
use Modules\Notes\Http\Controllers\Api\V1\TagController;

Route::prefix('v1')->name('v1.')->middleware('auth:api')->group(function(){


   Route::middleware(CheckToken::using('folders:manage'))->group(function () {
         Route::apiResource('folders', FolderController::class);
       });   
   Route::middleware(CheckToken::using('notes:read'))->group(function () {
         Route::apiResource('notes', NoteController::class)->only(['index', 'show']);
         Route::apiResource('tags', TagController::class)->only(['index', 'show']);
         });
         
         Route::middleware(CheckToken::using('notes:write'))->group(function () {            
            Route::apiResource('notes', NoteController::class)->except(['index', 'show']);      
            Route::post('notes/{note}/archive', [NoteController::class, 'archive'])->name('notes.archive');
            Route::post('notes/{note}/unarchive', [NoteController::class, 'unarchive'])->name('notes.unarchive');
            Route::post('notes/{note}/restore', [NoteController::class, 'restore'])->name('notes.restore')->withTrashed();
            Route::delete('notes/{note}/force', [NoteController::class, 'forceDestroy'])->name('notes.force')->withTrashed();
            Route::apiResource('tags', TagController::class)->except(['index', 'show']);
   });   
});


    