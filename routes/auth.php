<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route để lấy CSRF token (bắt buộc phải gọi trước khi login)
// Route::get('/sanctum/csrf-cookie', function(){
//     return response()->noContent();
// });

//Route để đăng nhập
Route::post('/login', [AuthController::class, 'login']);

// Route api request data có authentication
Route::middleware('auth:api')->group(function () {
    Route::get('/list-user', [AuthController::class, 'listUser']);
    Route::post('/add-user', [AuthController::class, 'addUser']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});