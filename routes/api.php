<?php

use App\Http\Controllers\Api\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/actors/prompt-validation', [ActorController::class, 'getPromptValidation']);
