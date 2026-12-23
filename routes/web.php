<?php

use App\Http\Controllers\Admin\BarcodeController;
use App\Http\Controllers\Admin\CharacterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SceneController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/ulasan', [LandingController::class, 'storeReview'])->name('reviews.store');
Route::get('/guidebook', [LandingController::class, 'guidebook'])->name('guidebook');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::put('/novel', [DashboardController::class, 'updateNovel'])->name('novel.update');

        Route::resource('scenes', SceneController::class)->except(['show']);
        Route::resource('barcodes', BarcodeController::class)->except(['show']);
        Route::resource('characters', CharacterController::class)->except(['show']);
        Route::resource('faqs', FaqController::class)->except(['show']);
        Route::resource('reviews', ReviewController::class)->except(['show']);
    });
