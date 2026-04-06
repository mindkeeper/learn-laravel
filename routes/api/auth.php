<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('detect-locale')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::Post('/register',[AuthController::class,'register']);
});
