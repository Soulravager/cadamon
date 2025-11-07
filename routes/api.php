<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserApiAuthController;
use App\Http\Controllers\Api\AdminApiAuthController;

// User API
Route::post('/user/register', [UserApiAuthController::class, 'register']);
Route::post('/user/login',    [UserApiAuthController::class, 'login']);

// Admin API
Route::post('/admin/register', [AdminApiAuthController::class, 'register']);
Route::post('/admin/login',    [AdminApiAuthController::class, 'login']);


Route::middleware('auth:api')->get('/user/me', function(\Illuminate\Http\Request $request){
    return $request->user();
});

Route::middleware('auth:admin-api')->get('/admin/me', function(\Illuminate\Http\Request $request){
    return $request->user(); 
});
