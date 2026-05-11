<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuizzController;

Route::get("/", [HomeController::class, 'index']);
Route::get('/quizz', [QuizzController::class, 'index']);