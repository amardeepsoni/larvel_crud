<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('home');
// });


############ Home Routes #####################
Route::get('/', [AuthController::class, 'index']);
############ Crud Routes ##############
Route::get('/crud', [AuthController::class, 'crud']);
Route::post('/crud', [AuthController::class, 'crud']);


