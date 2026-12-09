<?php

use App\Http\Controllers\Api\FamilleController;
use App\Http\Controllers\Api\MaterielController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    Route::apiResource('materiels', MaterielController::class)->only(['index', 'show']);
    Route::apiResource('familles', FamilleController::class)->only(['index', 'show']);
});
