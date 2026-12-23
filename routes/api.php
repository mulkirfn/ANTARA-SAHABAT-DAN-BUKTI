<?php

use App\Http\Controllers\Api\BarcodeApiController;
use App\Http\Controllers\Api\CharacterApiController;
use App\Http\Controllers\Api\FaqApiController;
use App\Http\Controllers\Api\NovelApiController;
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\SceneApiController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API Antara Sahabat dan Bukti aktif.',
    ]);
});

Route::get('/novel', [NovelApiController::class, 'show']);

Route::get('/barcodes/scan/{code}', [BarcodeApiController::class, 'scan']);
Route::apiResource('scenes', SceneApiController::class);
Route::apiResource('barcodes', BarcodeApiController::class);
Route::apiResource('characters', CharacterApiController::class);
Route::apiResource('faqs', FaqApiController::class);
Route::apiResource('reviews', ReviewApiController::class);
