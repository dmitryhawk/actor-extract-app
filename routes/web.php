<?php

use App\Http\Controllers\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActorController::class, 'index'])->name('actors.index');
Route::resource('actors', ActorController::class);
