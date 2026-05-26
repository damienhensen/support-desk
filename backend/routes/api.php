<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'authenticate']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('/users')->group(function () {
        Route::post('/invite', [AuthController::class, 'invite']);
        Route::get('/', fn(Request $request) => $request->user());
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('/organizations')->group(function () {
        Route::post('/create', [OrganizationController::class, 'create']);
        Route::get('/minimal', [OrganizationController::class, 'minimal']);
    });
});
