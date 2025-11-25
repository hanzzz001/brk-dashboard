<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PencairanController;

Route::get('/pencairan', [PencairanController::class, 'index']);
Route::post('/pencairan', [PencairanController::class, 'store']);
Route::get('/pencairan/{id}', [PencairanController::class, 'show']);
Route::put('/pencairan/{id}', [PencairanController::class, 'update']);
Route::delete('/pencairan/{id}', [PencairanController::class, 'destroy']);
