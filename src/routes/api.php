<?php

use App\Adapters\Controllers\Authors\CreateAuthorController;
use App\Adapters\Controllers\Authors\DeleteAuthorController;
use App\Adapters\Controllers\Authors\FindAllAuthorController;
use App\Adapters\Controllers\Authors\FindByIdAuthorController;
use App\Adapters\Controllers\Authors\UpdateAuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('authors')->group(function () {
    Route::get('/', FindAllAuthorController::class);
    Route::get('/{id}', FindByIdAuthorController::class);
    Route::post('/', CreateAuthorController::class);
    Route::put('/{id}', UpdateAuthorController::class);
    Route::delete('/{id}', DeleteAuthorController::class);
});
