<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ActionLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/logs', [ActionLogController::class, 'index'])->name('logs.index');
