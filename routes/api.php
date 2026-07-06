<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ActionLogController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/login', function () {
    return response()->json(['message' => 'Unauthenticated'], 401);
})->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/action-logs', [ActionLogController::class, 'store']);
    Route::get('/action-logs', [ActionLogController::class, 'index']);
});
