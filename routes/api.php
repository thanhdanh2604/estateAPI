<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EstateController;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\AmenityController;

Route::prefix('api/v1')->group(function () {
    // Estates Routes
    Route::prefix('estates')->group(function () {
        Route::get('/', [EstateController::class, 'index'])->name('estates.index');
        Route::post('/', [EstateController::class, 'store'])->name('estates.store');
        Route::get('/{id}', [EstateController::class, 'show'])->name('estates.show');
        Route::put('/{id}', [EstateController::class, 'update'])->name('estates.update');
        Route::delete('/{id}', [EstateController::class, 'destroy'])->name('estates.destroy');
        Route::get('/stats/overview', [EstateController::class, 'stats'])->name('estates.stats');
    });

    // Schools Routes
    Route::prefix('schools')->group(function () {
        Route::get('/', [SchoolController::class, 'index'])->name('schools.index');
        Route::post('/', [SchoolController::class, 'store'])->name('schools.store');
        Route::get('/{id}', [SchoolController::class, 'show'])->name('schools.show');
        Route::put('/{id}', [SchoolController::class, 'update'])->name('schools.update');
        Route::delete('/{id}', [SchoolController::class, 'destroy'])->name('schools.destroy');
        Route::get('/stats/overview', [SchoolController::class, 'stats'])->name('schools.stats');
    });

    // Amenities Routes
    Route::prefix('amenities')->group(function () {
        Route::get('/', [AmenityController::class, 'index'])->name('amenities.index');
        Route::post('/', [AmenityController::class, 'store'])->name('amenities.store');
        Route::get('/{id}', [AmenityController::class, 'show'])->name('amenities.show');
        Route::put('/{id}', [AmenityController::class, 'update'])->name('amenities.update');
        Route::delete('/{id}', [AmenityController::class, 'destroy'])->name('amenities.destroy');
    });
});
