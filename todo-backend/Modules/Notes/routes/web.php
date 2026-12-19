<?php

use Illuminate\Support\Facades\Route;
use Modules\Notes\Http\Controllers\NotesController;

Route::resource('notes', NotesController::class)->only('index')->names('notes');
