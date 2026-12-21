<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\SyncController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('books/sync', [BookController::class, 'sync']);
Route::get('sync-logs', [BookController::class, 'logs']);

Route::apiResource('books', BookController::class);

Route::post('sync', [SyncController::class, 'store'])->middleware('throttle:5,1');
Route::get('sync-logs', [SyncController::class, 'index']);