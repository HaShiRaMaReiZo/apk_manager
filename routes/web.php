<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApkController;

Route::get('/', function () {
    return view('welcome');
});

// APK Management Routes
Route::prefix('apks')->name('apk.')->group(function () {
    Route::get('/', [ApkController::class, 'index'])->name('index');
    Route::get('/create', [ApkController::class, 'create'])->name('create');
    Route::post('/', [ApkController::class, 'store'])->name('store');
    Route::get('/{apk}', [ApkController::class, 'show'])->name('show');
    Route::get('/{apk}/download', [ApkController::class, 'download'])->name('download');
    Route::get('/{apk}/link', [ApkController::class, 'getDownloadLink'])->name('link');
    Route::post('/{apk}/toggle-status', [ApkController::class, 'toggleStatus'])->name('toggle-status');
    Route::delete('/{apk}', [ApkController::class, 'destroy'])->name('destroy');
});

// API Routes for mobile apps
Route::prefix('api')->group(function () {
    Route::get('/latest-version', [ApkController::class, 'getLatestVersion'])->name('api.latest-version');
});
