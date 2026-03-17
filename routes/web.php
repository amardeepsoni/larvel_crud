<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('home');
// });

############ Crud Routes ##############
Route::get('/', [AuthController::class, 'index']);
Route::post('/', [AuthController::class, 'index']);
