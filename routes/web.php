<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeveloperAuthController;
use App\Http\Controllers\LandingController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Client Routes (Public access) - Renamed from /user to /apps
Route::prefix('apps')->name('client.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/folder/{folder}', [UserController::class, 'showFolder'])->name('folder');
    Route::get('/app/{apk}', [UserController::class, 'show'])->name('show');
    Route::get('/app/{apk}/download', [UserController::class, 'download'])->name('download');
    Route::get('/search', [UserController::class, 'search'])->name('search');
});

// Developer Authentication Routes
Route::prefix('developer')->name('developer.')->group(function () {
    Route::get('/login', [DeveloperAuthController::class, 'showLogin'])->name('login');
    Route::post('/auth', [DeveloperAuthController::class, 'authenticate'])->name('auth');
    Route::post('/logout', [DeveloperAuthController::class, 'logout'])->name('logout');
});

// Developer Routes (Protected)
Route::prefix('developer')->name('developer.')->middleware('developer')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/apks', [AdminController::class, 'index'])->name('apks.index');
    Route::get('/apks/create', [AdminController::class, 'create'])->name('apks.create');
    Route::post('/apks', [AdminController::class, 'store'])->name('apks.store');
    Route::get('/apks/{apk}', [AdminController::class, 'show'])->name('apks.show');
    Route::post('/apks/{apk}/toggle-status', [AdminController::class, 'toggleStatus'])->name('apks.toggle-status');
    Route::post('/apks/{apk}/set-latest', [AdminController::class, 'setAsLatest'])->name('apks.set-latest');
    Route::delete('/apks/{apk}', [AdminController::class, 'destroy'])->name('apks.destroy');
    Route::get('/folder/{folder}', [AdminController::class, 'showFolder'])->name('folder');
});
