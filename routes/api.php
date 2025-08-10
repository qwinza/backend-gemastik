<?php

use App\Http\Controllers\NavbarController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/navbar/{role}', [NavbarController::class, 'getByRole']);
